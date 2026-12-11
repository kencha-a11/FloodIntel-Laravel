
import pandas as pd

file = r"C:\Projects\rush\tools\open-meteo-14.94N120.81E8m.csv"

df = pd.read_csv(
    file,
    skiprows=2,
    nrows=150000,
    low_memory=False
)

# Keep valid hourly records only
df["time"] = pd.to_datetime(df["time"], errors="coerce")
df = df.dropna(subset=["time"]).copy()

# Convert weather measurements to numeric
weather_columns = [
    "rain (mm)",
    "precipitation (mm)",
    "relative_humidity_2m (%)",
    "temperature_2m (°C)"
]

for column in weather_columns:
    df[column] = pd.to_numeric(
        df[column],
        errors="coerce"
    )

df = df.sort_values("time")

# Timestamp validation
expected = pd.date_range(
    start="2010-01-01 00:00",
    end="2025-12-31 23:00",
    freq="h"
)

actual = pd.DatetimeIndex(df["time"])
missing = expected.difference(actual)

print("TOTAL RECORDS:", len(df))
print("DUPLICATE TIMESTAMPS:", df["time"].duplicated().sum())
print("MISSING TIMESTAMPS:", len(missing))
print("MISSING WEATHER VALUES:")
print(df[weather_columns].isna().sum())

# Rainfall statistics
print("\nRAINFALL STATISTICS")
print(df["rain (mm)"].describe())

# Annual rainfall totals
df["year"] = df["time"].dt.year

print("\nANNUAL RAINFALL TOTALS (mm)")
print(
    df.groupby("year")["rain (mm)"]
    .sum()
    .round(2)
)

# Export cleaned hourly dataset
df.to_csv(
    r"C:\Projects\rush\tools\weather_hourly_clean.csv",
    index=False
)

print("\nCleaned dataset exported successfully.")
