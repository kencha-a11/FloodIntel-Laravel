<?php

namespace App\Services;

class DemElevationService
{
    private const HEADER_SIZE = 40;
    private const NODATA_VALUE = -32768;

    private string $demPath;

    public function __construct()
    {
        $this->demPath = storage_path(
            'app/public/maps/apalit-dem.bin'
        );
    }

    /**
     * Get ground elevation at a GPS coordinate.
     *
     * Returns elevation in meters or null when unavailable.
     */
    public function getElevation(
        float $latitude,
        float $longitude
    ): ?float {
        if (!is_file($this->demPath)) {
            return null;
        }

        $handle = fopen($this->demPath, 'rb');

        if ($handle === false) {
            return null;
        }

        try {
            $headerBytes = fread($handle, self::HEADER_SIZE);

            if ($headerBytes === false || strlen($headerBytes) !== self::HEADER_SIZE) {
                return null;
            }

            $header = unpack(
                'Vwidth/Vheight/eoriginLongitude/eoriginLatitude/elongitudeResolution/elatitudeResolution',
                $headerBytes
            );

            if (!$header) {
                return null;
            }

            $width = (int) $header['width'];
            $height = (int) $header['height'];

            $originLongitude = (float) $header['originLongitude'];
            $originLatitude = (float) $header['originLatitude'];

            $longitudeResolution = (float) $header['longitudeResolution'];
            $latitudeResolution = (float) $header['latitudeResolution'];

            if (
                $width <= 0 ||
                $height <= 0 ||
                $longitudeResolution == 0 ||
                $latitudeResolution == 0
            ) {
                return null;
            }

            /*
             * Convert GPS coordinates into raster pixel indices.
             *
             * The DEM origin represents the upper-left pixel corner.
             */
            $column = (int) floor(
                ($longitude - $originLongitude) / $longitudeResolution
            );

            $row = (int) floor(
                ($latitude - $originLatitude) / $latitudeResolution
            );

            if (
                $column < 0 ||
                $column >= $width ||
                $row < 0 ||
                $row >= $height
            ) {
                return null;
            }

            /*
             * Each elevation value occupies 2 bytes.
             * The binary values are signed 16-bit integers in centimeters.
             */
            $pixelIndex = ($row * $width) + $column;

            $offset = self::HEADER_SIZE + ($pixelIndex * 2);

            if (fseek($handle, $offset) !== 0) {
                return null;
            }

            $pixelBytes = fread($handle, 2);

            if ($pixelBytes === false || strlen($pixelBytes) !== 2) {
                return null;
            }

            // Read little-endian unsigned 16-bit value.
            $unsignedValue = unpack('vvalue', $pixelBytes)['value'];

            // Convert to signed 16-bit integer.
            $elevationCm = $unsignedValue >= 32768
                ? $unsignedValue - 65536
                : $unsignedValue;

            if ($elevationCm === self::NODATA_VALUE) {
                return null;
            }

            // Convert centimeters to meters.
            return round($elevationCm / 100, 2);
        } finally {
            fclose($handle);
        }
    }
}