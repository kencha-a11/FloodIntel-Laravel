import json
import struct
from pathlib import Path

from shapely.geometry import Point, shape

ROOT = Path(__file__).resolve().parent.parent
MAPS = ROOT / "storage" / "app" / "public" / "maps"

DEM_PATH = MAPS / "apalit-dem.bin"
WATER_PATH = MAPS / "apalit-water.bin"
ELEVATION_PATH = MAPS / "apalit-elevation.json"

# Replace or extend this list with the coordinates you want to diagnose.
# Format: (location number, latitude, longitude)
points = [
    (1, 14.966842, 120.779572),
    (2, 14.953990, 120.771933),
    (3, 14.948185, 120.763178),
    (4, 14.934833, 120.782061),
    (5, 14.930687, 120.767641),
    (6, 14.955731, 120.830555),
    (7, 14.937072, 120.738888),
    (8, 14.955897, 120.746698),
    (9, 14.938234, 120.748844),
]

dem_bytes = DEM_PATH.read_bytes()
water_bytes = WATER_PATH.read_bytes()
geojson = json.loads(ELEVATION_PATH.read_text(encoding="utf-8"))

width, height, origin_lon, origin_lat, lon_res, lat_res = struct.unpack_from(
    "<iidddd", dem_bytes, 0
)
header_size = 40
dem_values = dem_bytes[header_size:]
water_values = water_bytes[header_size:]

elevation_features = [
    (shape(feature["geometry"]), feature.get("properties", {}))
    for feature in geojson["features"]
]

print(f"DEM dimensions: {width} x {height}")
print(f"Elevation polygons: {len(elevation_features)}")
print()

for number, lat, lon in points:
    col = int((lon - origin_lon) / lon_res)
    row = int((lat - origin_lat) / lat_res)

    print(f"LOCATION #{number}: {lat}, {lon}")

    if not (0 <= col < width and 0 <= row < height):
        print("  Outside DEM grid")
        print()
        continue

    index = row * width + col

    elevation_cm = struct.unpack_from("<h", dem_values, index * 2)[0]
    water_value = water_values[index]

    if elevation_cm == -32768:
        elevation = "NODATA"
    else:
        elevation = f"{elevation_cm / 100:.2f} m"

    point = Point(lon, lat)

    matching = [
        properties
        for polygon, properties in elevation_features
        if polygon.covers(point)
    ]

    print(f"  Grid row: {row}, column: {col}")
    print(f"  DEM elevation: {elevation}")
    print(f"  Water mask: {water_value}")
    print(f"  Elevation polygon matches: {len(matching)}")

    if matching:
        print(f"  Polygon label: {matching[0].get('label')}")
        print(f"  Polygon color: {matching[0].get('color')}")
    else:
        print("  Polygon: NOT FOUND")

    print()
