#!/usr/bin/env node
/**
 * Convert the Apalit barangay boundary GeoJSON into ESRI Shapefiles usable
 * as a clip mask / AOI when deriving a DTM from LiDAR point clouds:
 *
 *   tools/apalit_4326.*    WGS84 geographic (EPSG:4326)
 *   tools/apalit_utm51n.*  WGS84 / UTM zone 51N (EPSG:32651)  <- recommended
 *
 * UTM projection uses the standard WGS84 Transverse Mercator formulas
 * (Snyder, Map Projections, eqs. 8-9, 12-14).
 *
 * Usage:  node tools/make_apalit_shp.mjs [input.geojson] [outDir]
 */
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs'
import { dirname, join } from 'node:path'
import { fileURLToPath } from 'node:url'

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..')
const INPUT = process.argv[2] ?? join(ROOT, 'src', 'data', 'apalit_geojson.json')
const OUT = process.argv[3] ?? join(ROOT, 'tools')
mkdirSync(OUT, { recursive: true })

// ---------------- WGS84 / UTM zone 51N forward projection ----------------
const ZONE = 51
const A = 6378137
const INV_F = 298.257223563
const F = 1 / INV_F
const E2 = F * (2 - F)
const E2P = E2 / (1 - E2)
const K0 = 0.9996
const E0 = 500000
const D2R = Math.PI / 180
const LON0 = (ZONE * 6 - 183) * D2R

function toUtm(lon, lat) {
  const phi = lat * D2R
  const lam = lon * D2R
  const sinp = Math.sin(phi)
  const cosphi = Math.cos(phi)
  const N = A / Math.sqrt(1 - E2 * sinp * sinp)
  const T = Math.tan(phi) ** 2
  const C = E2P * cosphi ** 2
  const Aa = cosphi * (lam - LON0)
  const M =
    A *
    ((1 - E2 / 4 - (3 * E2 ** 2) / 64 - (5 * E2 ** 3) / 256) * phi -
      ((3 * E2) / 8 + (3 * E2 ** 2) / 32 + (45 * E2 ** 3) / 1024) * Math.sin(2 * phi) +
      ((15 * E2 ** 2) / 256 + (45 * E2 ** 3) / 1024) * Math.sin(4 * phi) -
      ((35 * E2 ** 3) / 3072) * Math.sin(6 * phi))
  const easting =
    K0 *
      N *
      (Aa +
        ((1 - T + C) * Aa ** 3) / 6 +
        ((5 - 18 * T + T ** 2 + 72 * C - 58 * E2P) * Aa ** 5) / 120) +
    E0
  const northing =
    K0 *
    (M +
      N *
        Math.tan(phi) *
        (Aa ** 2 / 2 +
          ((5 - T + 9 * C + 4 * C ** 2) * Aa ** 4) / 24 +
          ((61 - 58 * T + T ** 2 + 600 * C - 330 * E2P) * Aa ** 6) / 720))
  return [easting, northing]
}

// ---------------- Geometry -> records ----------------
function ringsOf(geometry) {
  // Returns an array of closed rings (each an array of [x, y]).
  const coords = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.coordinates
  const rings = []
  for (const poly of coords) {
    for (const ring of poly) {
      if (ring.length < 4) continue
      const pts = ring.map(([x, y]) => [x, y])
      if (pts[0][0] !== pts[pts.length - 1][0] || pts[0][1] !== pts[pts.length - 1][1]) {
        pts.push(pts[0])
      }
      rings.push(pts)
    }
  }
  return rings
}

function toRecords(fc, project) {
  return fc.features
    .filter((f) => f.geometry?.type === 'Polygon' || f.geometry?.type === 'MultiPolygon')
    .map((f) => {
      const parts = ringsOf(f.geometry).map((ring) => ring.map(([x, y]) => project(x, y)))
      const all = parts.flat()
      const xs = all.map((p) => p[0])
      const ys = all.map((p) => p[1])
      const bbox = [Math.min(...xs), Math.min(...ys), Math.max(...xs), Math.max(...ys)]
      const props = f.properties ?? {}
      return {
        bbox,
        parts,
        attrs: {
          OBJECTID: String(props.objectid ?? ''),
          BRGY_NAME: String(props.brgy_name ?? ''),
          CITY_NAME: String(props.city_name ?? ''),
          PROV_NAME: String(props.prov_name ?? ''),
          REG_NAME: String(props.reg_name ?? ''),
        },
      }
    })
}

// ---------------- Shapefile binary writer ----------------
const BE = (v) => Buffer.from([(v >>> 24) & 0xff, (v >>> 16) & 0xff, (v >>> 8) & 0xff, v & 0xff])
const LE = (v) => Buffer.from([v & 0xff, (v >>> 8) & 0xff, (v >>> 16) & 0xff, (v >>> 24) & 0xff])
const DLE = (v) => {
  const b = Buffer.alloc(8)
  b.writeDoubleLE(v, 0)
  return b
}
const I32 = (v) => {
  const b = Buffer.alloc(4)
  b.writeInt32LE(v, 0)
  return b
}

function fileHeader(fileLengthWords, bbox) {
  const h = Buffer.alloc(100)
  BE(9994).copy(h, 0) // file code (big-endian)
  BE(fileLengthWords).copy(h, 24)
  LE(1000).copy(h, 28) // version
  LE(5).copy(h, 32) // shape type = Polygon
  DLE(bbox[0]).copy(h, 36)
  DLE(bbox[1]).copy(h, 44)
  DLE(bbox[2]).copy(h, 52)
  DLE(bbox[3]).copy(h, 60)
  return h // z/m ranges stay 0
}

function recordBytes(rec) {
  const nParts = rec.parts.length
  const nPoints = rec.parts.reduce((n, p) => n + p.length, 0)
  const body = Buffer.alloc(44 + 4 * nParts + 16 * nPoints)
  let o = 0
  I32(5).copy(body, o); o += 4 // shape type
  DLE(rec.bbox[0]).copy(body, o); o += 8
  DLE(rec.bbox[1]).copy(body, o); o += 8
  DLE(rec.bbox[2]).copy(body, o); o += 8
  DLE(rec.bbox[3]).copy(body, o); o += 8
  I32(nParts).copy(body, o); o += 4
  I32(nPoints).copy(body, o); o += 4
  let pi = 0
  for (const part of rec.parts) {
    I32(pi).copy(body, o); o += 4
    pi += part.length
  }
  for (const [x, y] of rec.parts.flat()) {
    DLE(x).copy(body, o); o += 8
    DLE(y).copy(body, o); o += 8
  }
  return body
}

function writeShp(base, records) {
  const bodies = records.map((r) => recordBytes(r))
  const contentWords = bodies.reduce((n, b) => n + b.length / 2, 0)
  const fileLengthWords = 50 + records.length * 4 + contentWords
  const xmin = Math.min(...records.map((r) => r.bbox[0]))
  const ymin = Math.min(...records.map((r) => r.bbox[1]))
  const xmax = Math.max(...records.map((r) => r.bbox[2]))
  const ymax = Math.max(...records.map((r) => r.bbox[3]))
  const header = fileHeader(fileLengthWords, [xmin, ymin, xmax, ymax])

  const shp = Buffer.alloc(fileLengthWords * 2)
  header.copy(shp, 0)
  let o = 100
  const shxRecords = []
  let offsetWords = 50
  records.forEach((r, i) => {
    const contentLengthWords = bodies[i].length / 2
    BE(i + 1).copy(shp, o); o += 4
    BE(contentLengthWords).copy(shp, o); o += 4
    bodies[i].copy(shp, o); o += bodies[i].length
    shxRecords.push([offsetWords, contentLengthWords])
    offsetWords += contentLengthWords + 4
  })
  if (o !== shp.length) throw new Error(`shp length mismatch: wrote ${o}, buffer ${shp.length}`)
  writeFileSync(`${base}.shp`, shp)

  const shxLen = 50 + records.length * 4
  const shx = Buffer.alloc(shxLen * 2)
  fileHeader(shxLen, [xmin, ymin, xmax, ymax]).copy(shx, 0)
  o = 100
  for (const [off, len] of shxRecords) {
    BE(off).copy(shx, o); o += 4
    BE(len).copy(shx, o); o += 4
  }
  writeFileSync(`${base}.shx`, shx)
}

// ---------------- dBASE III writer ----------------
const FIELDS = [
  ['OBJECTID', 'N', 10, 0],
  ['BRGY_NAME', 'C', 60, 0],
  ['CITY_NAME', 'C', 40, 0],
  ['PROV_NAME', 'C', 40, 0],
  ['REG_NAME', 'C', 40, 0],
]

function writeDbf(base, records) {
  const now = new Date()
  const headerLen = 32 + 32 * FIELDS.length + 1
  const recLen = 1 + FIELDS.reduce((n, [, , len]) => n + len, 0)
  const buf = Buffer.alloc(headerLen + recLen * records.length + 1)
  buf[0] = 0x03 // dBASE III
  buf[1] = now.getFullYear() - 1900
  buf[2] = now.getMonth() + 1
  buf[3] = now.getDate()
  LE(records.length).copy(buf, 4)
  buf.writeInt16LE(headerLen, 8)
  buf.writeInt16LE(recLen, 10)
  let o = 32
  for (const [name, type, len, dec] of FIELDS) {
    buf.write(name.slice(0, 10), o, 'ascii')
    buf[o + 11] = type.charCodeAt(0)
    buf[o + 16] = len
    buf[o + 17] = dec
    o += 32
  }
  buf[o] = 0x0d
  o += 1
  for (const rec of records) {
    buf[o] = 0x20 // not deleted
    o += 1
    for (const [name, type, len] of FIELDS) {
      let val = rec.attrs[name] ?? ''
      if (type === 'N') val = String(val).padStart(len, ' ')
      else val = String(val).padEnd(len, ' ')
      buf.write(val.slice(0, len), o, 'ascii')
      o += len
    }
  }
  buf[o] = 0x1a
  writeFileSync(`${base}.dbf`, buf)
}

// ---------------- Main ----------------
const fc = JSON.parse(readFileSync(INPUT, 'utf8'))

const recs4326 = toRecords(fc, (x, y) => [x, y])
writeShp(join(OUT, 'apalit_4326'), recs4326)
writeDbf(join(OUT, 'apalit_4326'), recs4326)
writeFileSync(
  join(OUT, 'apalit_4326.prj'),
  'GEOGCS["WGS 84",DATUM["WGS_1984",SPHEROID["WGS 84",6378137,298.257223563]],PRIMEM["Greenwich",0],UNIT["degree",0.0174532925199433],AUTHORITY["EPSG","4326"]]',
)

const recsUtm = toRecords(fc, toUtm)
writeShp(join(OUT, 'apalit_utm51n'), recsUtm)
writeDbf(join(OUT, 'apalit_utm51n'), recsUtm)
writeFileSync(
  join(OUT, 'apalit_utm51n.prj'),
  'PROJCS["WGS 84 / UTM zone 51N",GEOGCS["WGS 84",DATUM["WGS_1984",SPHEROID["WGS 84",6378137,298.257223563]],PRIMEM["Greenwich",0],UNIT["degree",0.0174532925199433]],PROJECTION["Transverse_Mercator"],PARAMETER["latitude_of_origin",0],PARAMETER["central_meridian",123],PARAMETER["scale_factor",0.9996],PARAMETER["false_easting",500000],PARAMETER["false_northing",0],UNIT["metre",1],AUTHORITY["EPSG","32651"]]',
)

console.log(
  `wrote ${recs4326.length} barangay features -> apalit_4326.{shp,shx,dbf,prj} and apalit_utm51n.{shp,shx,dbf,prj}`,
)
const b = recsUtm.reduce(
  (acc, r) => [Math.min(acc[0], r.bbox[0]), Math.min(acc[1], r.bbox[1]), Math.max(acc[2], r.bbox[2]), Math.max(acc[3], r.bbox[3])],
  [Infinity, Infinity, -Infinity, -Infinity],
)
console.log(`utm51n extent (m): x ${b[0].toFixed(1)}..${b[2].toFixed(1)}, y ${b[1].toFixed(1)}..${b[3].toFixed(1)}`)
