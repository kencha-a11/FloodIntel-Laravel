
import pandas as pd

file = r"C:\Projects\rush\tools\open-meteo-14.94N120.81E8m.csv"

# Read hourly section
df = pd.read_csv(file, skiprows=2, nrows=140250)

print("HOURLY DATA SUMMARY")
print("Rows:", len(df))
print("Columns:", df.columns.tolist())
print("Missing values:")
print(df.isnull().sum())
print("\nStatistics:")
print(df.describe(include="all"))
print("\nFirst records:")
print(df.head(10))
print("\nLast records:")
print(df.tail(10))

# Check rainfall duplication
if "rain (mm)" in df.columns and "precipitation (mm)" in df.columns:
    print("\nRain and precipitation identical:",
          df["rain (mm)"].equals(df["precipitation (mm)"]))

# Save summary
df.describe().to_csv(
    r"C:\Projects\rush\tools\weather-summary.csv"
)

print("\nSummary saved.")
