import json
import shutil
from pathlib import Path

from shapely import make_valid
from shapely.geometry import MultiPolygon, Polygon, mapping, shape
from shapely.ops import unary_union


BASE = Path(__file__).resolve().parent.parent
BOUNDARY_FILE = BASE / "src/data/apalit_geojson.json"
WATER_FILE = BASE / "storage/app/public/maps/apalit-water.geojson"
BACKUP_FILE = WATER_FILE.with_name("apalit-water-original.geojson")


def load_geojson(path):
    """Load features from a GeoJSON file."""
    if not path.exists():
        raise FileNotFoundError(f"GeoJSON file not found: {path}")

    with path.open("r", encoding="utf-8") as file:
        data = json.load(file)

    if data.get("type") == "FeatureCollection":
        return data.get("features", [])
    if data.get("type") == "Feature":
        return [data]

    raise ValueError(f"Unsupported GeoJSON structure: {path}")


def polygon_parts(geometry):
    """Extract polygon components from a geometry."""
    if geometry.is_empty:
        return []
    if isinstance(geometry, Polygon):
        return [geometry]
    if isinstance(geometry, MultiPolygon):
        return list(geometry.geoms)
    if hasattr(geometry, "geoms"):
        parts = []
        for item in geometry.geoms:
            parts.extend(polygon_parts(item))
        return parts
    return []


def repair_geometry(geometry):
    """Repair an invalid geometry and return its polygon parts."""
    if geometry.is_empty:
        return []

    if not geometry.is_valid:
        geometry = make_valid(geometry)

    return polygon_parts(geometry)


def build_boundary():
    """Build a single Apalit boundary geometry from the boundary GeoJSON."""
    parts = []
    repaired_count = 0

    for feature in load_geojson(BOUNDARY_FILE):
        geometry = feature.get("geometry")
        if not geometry:
            continue

        geom = shape(geometry)

        if not geom.is_valid:
            repaired_count += 1

        parts.extend(repair_geometry(geom))

    if not parts:
        raise ValueError(f"No usable polygon geometries found: {BOUNDARY_FILE}")

    boundary = unary_union(parts)

    if not boundary.is_valid:
        boundary = make_valid(boundary)

    boundary_parts = polygon_parts(boundary)

    if not boundary_parts:
        raise ValueError(f"Boundary repair produced no polygons: {BOUNDARY_FILE}")

    boundary = unary_union(boundary_parts)

    print(f"Boundary polygon parts: {len(boundary_parts)}")
    print(f"Boundary geometries repaired: {repaired_count}")

    return boundary


def clip_feature(feature, boundary):
    """Clip one waterway feature to the Apalit boundary."""
    geometry = feature.get("geometry")
    if not geometry:
        return None

    geom = shape(geometry)
    clipped_parts = []

    for part in repair_geometry(geom):
        clipped = part.intersection(boundary)

        if clipped.is_empty:
            continue

        clipped_parts.extend(repair_geometry(clipped))

    if not clipped_parts:
        return None

    clipped_geometry = unary_union(clipped_parts)

    if not clipped_geometry.is_valid:
        clipped_geometry = make_valid(clipped_geometry)

    clipped_parts = polygon_parts(clipped_geometry)

    if not clipped_parts:
        return None

    if len(clipped_parts) == 1:
        output_geometry = clipped_parts[0]
    else:
        output_geometry = MultiPolygon(clipped_parts)

    output_feature = {
        "type": "Feature",
        "properties": feature.get("properties", {}),
        "geometry": mapping(output_geometry),
    }

    if "id" in feature:
        output_feature["id"] = feature["id"]

    return output_feature


def main():
    boundary = build_boundary()

    if BACKUP_FILE.exists():
        source_file = BACKUP_FILE
        print(f"Original backup already exists, clipping from: {source_file}")
    else:
        source_file = WATER_FILE

    water_features = load_geojson(source_file)

    print(f"Waterway features loaded: {len(water_features)}")
    print(f"Waterway source: {source_file}")

    clipped_features = []
    skipped_features = 0

    for feature in water_features:
        clipped = clip_feature(feature, boundary)

        if clipped is None:
            skipped_features += 1
            continue

        clipped_features.append(clipped)

    if not clipped_features:
        raise ValueError("Clipping produced no waterway features.")

    # A tiny tolerance avoids false positives from floating-point coordinate
    # differences along shared polygon edges.
    boundary_for_check = boundary.buffer(1e-12)

    outside_count = sum(
        1
        for feature in clipped_features
        if not boundary_for_check.covers(shape(feature["geometry"]))
    )

    if not BACKUP_FILE.exists():
        print(f"Backing up original water GeoJSON to: {BACKUP_FILE}")
        shutil.copy2(WATER_FILE, BACKUP_FILE)

    output = {
        "type": "FeatureCollection",
        "features": clipped_features,
    }

    temporary_file = WATER_FILE.with_name("apalit-water.clipped.tmp")

    with temporary_file.open("w", encoding="utf-8") as file:
        json.dump(output, file, ensure_ascii=False, indent=2)

    temporary_file.replace(WATER_FILE)

    print(f"Clipped waterway features written: {len(clipped_features)}")
    print(f"Waterway features skipped: {skipped_features}")
    print(f"Clipped geometries outside Apalit boundary: {outside_count}")
    print(f"Output: {WATER_FILE}")


if __name__ == "__main__":
    main()
