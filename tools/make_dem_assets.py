import json
import struct
from pathlib import Path

import numpy as np
import rasterio
from rasterio.features import rasterize, shapes
from shapely.geometry import shape, mapping, Polygon, MultiPolygon
from shapely import make_valid
from shapely.ops import unary_union


# --------------------------------------------------
# PROJECT PATHS
# --------------------------------------------------

ROOT = Path(__file__).resolve().parent.parent

DEM_FILE = ROOT / "tools" / "Apalit_Copernicus_DEM.tif"
BOUNDARY_FILE = ROOT / "src" / "data" / "apalit_geojson.json"
WATER_FILE = ROOT / "storage" / "app" / "public" / "maps" / "apalit-water.geojson"

OUTPUT_DIR = ROOT / "storage" / "app" / "public" / "maps"

DEM_OUTPUT = OUTPUT_DIR / "apalit-dem.bin"
WATER_OUTPUT = OUTPUT_DIR / "apalit-water.bin"
ELEVATION_OUTPUT = OUTPUT_DIR / "apalit-elevation.json"


# --------------------------------------------------
# ELEVATION BANDS (METERS)
# --------------------------------------------------

BANDS = [
    {"id": 1, "min": None, "max": 0, "label": "Below sea level", "color": "#8b0000"},
    {"id": 2, "min": 0, "max": 1, "label": "0–1 m", "color": "#e53935"},
    {"id": 3, "min": 1, "max": 2, "label": "1–2 m", "color": "#fb8c00"},
    {"id": 4, "min": 2, "max": 3, "label": "2–3 m", "color": "#fdd835"},
    {"id": 5, "min": 3, "max": 5, "label": "3–5 m", "color": "#dce775"},
    {"id": 6, "min": 5, "max": 10, "label": "5–10 m", "color": "#9ccc65"},
    {"id": 7, "min": 10, "max": 16, "label": "10–16 m", "color": "#43a047"},
    {"id": 8, "min": 16, "max": None, "label": "16+ m", "color": "#80cbc4"},
]


def load_geojson_union(path):
    """Load, repair, and combine GeoJSON polygon geometries."""

    if not path.exists():
        raise FileNotFoundError(f"GeoJSON file not found: {path}")

    with path.open("r", encoding="utf-8") as file:
        data = json.load(file)

    if data.get("type") == "FeatureCollection":
        features = data.get("features", [])
    elif data.get("type") == "Feature":
        features = [data]
    else:
        raise ValueError(f"Unsupported GeoJSON structure: {path}")

    geometries = []

    def collect_polygons(geom):
        """Extract polygon parts from repaired geometry."""
        if geom.is_empty:
            return

        if isinstance(geom, Polygon):
            geometries.append(geom)

        elif isinstance(geom, MultiPolygon):
            geometries.extend(
                polygon for polygon in geom.geoms
                if not polygon.is_empty
            )

        elif hasattr(geom, "geoms"):
            for part in geom.geoms:
                collect_polygons(part)

    repaired_count = 0

    for feature in features:
        geometry = feature.get("geometry")

        if not geometry:
            continue

        geom = shape(geometry)

        if not geom.is_valid:
            geom = make_valid(geom)
            repaired_count += 1

        collect_polygons(geom)

    if not geometries:
        raise ValueError(f"No usable polygon geometries found: {path}")

    print(f"Polygon parts loaded: {len(geometries)}")
    print(f"Invalid geometries repaired: {repaired_count}")

    result = unary_union(geometries)

    if not result.is_valid:
        result = make_valid(result)

    if result.is_empty:
        raise ValueError(f"Geometry repair produced an empty result: {path}")

    return result

def write_binary_grid(path, values, transform):
    """
    Binary format:
      Header: <iidddd
        uint32 width
        uint32 height
        float64 top-left longitude
        float64 top-left latitude
        float64 longitude pixel resolution
        float64 latitude pixel resolution (normally negative)

      Payload: row-major values.
    """
    height, width = values.shape

    with path.open("wb") as file:
        file.write(
            struct.pack(
                "<iidddd",
                width,
                height,
                transform.c,
                transform.f,
                transform.a,
                transform.e,
            )
        )
        file.write(values.tobytes(order="C"))


def main():
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)

    print("Loading Apalit boundary...")
    boundary = load_geojson_union(BOUNDARY_FILE)

    print("Loading waterway geometry...")
    water_geometry = load_geojson_union(WATER_FILE)

    print("Reading Copernicus DEM...")

    with rasterio.open(DEM_FILE) as dataset:
        if dataset.crs is None or dataset.crs.to_epsg() != 4326:
            raise ValueError(
                f"Expected DEM CRS EPSG:4326, got {dataset.crs}"
            )

        transform = dataset.transform
        width = dataset.width
        height = dataset.height
        nodata = dataset.nodata

        elevation = dataset.read(1).astype(np.float32)

        print(f"DEM dimensions: {width} x {height}")
        print(f"DEM bounds: {dataset.bounds}")
        print(f"DEM resolution: {dataset.res}")
        print(f"NoData value: {nodata}")

    print("Creating barangay and water masks...")

    boundary_mask = rasterize(
        [(mapping(boundary), 1)],
        out_shape=(height, width),
        transform=transform,
        fill=0,
        all_touched=True,
        dtype="uint8",
    ).astype(bool)

    water_mask = rasterize(
        [(mapping(water_geometry), 1)],
        out_shape=(height, width),
        transform=transform,
        fill=0,
        all_touched=True,
        dtype="uint8",
    ).astype(bool)

    valid_mask = boundary_mask & np.isfinite(elevation)

    if nodata is not None:
        valid_mask &= elevation != nodata

    if not np.any(valid_mask):
        raise ValueError(
            "No valid DEM pixels overlap the barangay boundary. "
            "Check that the boundary GeoJSON uses EPSG:4326."
        )

    # Keep the water mask within the barangay boundary.
    water_mask &= boundary_mask

    # --------------------------------------------------
    # 1. WRITE ELEVATION BINARY
    # --------------------------------------------------

    print("Writing elevation binary...")

    # Convert meters to centimeters.
    # -32768 is reserved for NoData.
    elevation_cm = np.full(
        (height, width),
        -32768,
        dtype="<i2",
    )

    scaled = np.rint(elevation[valid_mask] * 100)

    if np.any(scaled < -32767) or np.any(scaled > 32767):
        raise ValueError(
            "Elevation values exceed the supported int16 centimeter range."
        )

    elevation_cm[valid_mask] = scaled.astype("<i2")

    write_binary_grid(DEM_OUTPUT, elevation_cm, transform)

    # --------------------------------------------------
    # 2. WRITE WATER BINARY
    # --------------------------------------------------

    print("Writing water binary...")

    water_binary = water_mask.astype("uint8")
    write_binary_grid(WATER_OUTPUT, water_binary, transform)

    # --------------------------------------------------
    # 3. CREATE ELEVATION BAND GEOJSON
    # --------------------------------------------------

    print("Generating elevation polygons...")

    # Include all valid DEM cells inside the Apalit boundary.
    # Do not exclude mapped waterways from terrain elevation.
    terrain_mask = valid_mask

    band_grid = np.zeros((height, width), dtype="uint8")

    for band in BANDS:
        band_id = band["id"]

        if band["min"] is None:
            condition = elevation < band["max"]
        elif band["max"] is None:
            condition = elevation >= band["min"]
        else:
            condition = (
                (elevation >= band["min"])
                & (elevation < band["max"])
            )

        band_grid[terrain_mask & condition] = band_id

    band_lookup = {band["id"]: band for band in BANDS}

    output_features = []

    for geometry, value in shapes(
        band_grid,
        mask=band_grid > 0,
        transform=transform,
        connectivity=4,
    ):
        band_id = int(value)
        band = band_lookup[band_id]

        geom = shape(geometry)

        if geom.is_empty:
            continue

        # Simplify slightly while preserving polygon topology.
        geom = geom.simplify(
            0.00008,
            preserve_topology=True,
        )

        if geom.is_empty or geom.area < 0.00000002:
            continue

        output_features.append({
            "type": "Feature",
            "properties": {
                "band_id": band_id,
                "label": band["label"],
                "min_elevation_m": band["min"],
                "max_elevation_m": band["max"],
                "color": band["color"],
            },
            "geometry": mapping(geom),
        })

    elevation_geojson = {
        "type": "FeatureCollection",
        "name": "Apalit Terrain Elevation Bands",
        "crs": {
            "type": "name",
            "properties": {
                "name": "urn:ogc:def:crs:OGC:1.3:CRS84"
            },
        },
        "features": output_features,
    }

    with ELEVATION_OUTPUT.open("w", encoding="utf-8") as file:
        json.dump(elevation_geojson, file, separators=(",", ":"))

    # --------------------------------------------------
    # 4. VALIDATE OUTPUTS
    # --------------------------------------------------

    expected_header_size = struct.calcsize("<iidddd")
    expected_dem_size = expected_header_size + width * height * 2
    expected_water_size = expected_header_size + width * height

    actual_dem_size = DEM_OUTPUT.stat().st_size
    actual_water_size = WATER_OUTPUT.stat().st_size

    if actual_dem_size != expected_dem_size:
        raise ValueError("Elevation binary size validation failed.")

    if actual_water_size != expected_water_size:
        raise ValueError("Water binary size validation failed.")

    print("\nDEM asset generation completed.")
    print(f"Elevation binary: {DEM_OUTPUT}")
    print(f"Water binary:     {WATER_OUTPUT}")
    print(f"Elevation GeoJSON:{ELEVATION_OUTPUT}")
    print(f"Elevation polygons: {len(output_features)}")
    print(f"Valid DEM pixels: {int(valid_mask.sum())}")
    print(f"Water pixels: {int(water_mask.sum())}")
    print(f"Elevation binary size: {actual_dem_size:,} bytes")
    print(f"Water binary size: {actual_water_size:,} bytes")


if __name__ == "__main__":
    main()
