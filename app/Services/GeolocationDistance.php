<?php

namespace App\Services;

class GeolocationDistance
{
    public function meters(float $fromLatitude, float $fromLongitude, float $toLatitude, float $toLongitude): int
    {
        $earthRadius = 6371000;
        $fromLatitude = deg2rad($fromLatitude);
        $toLatitude = deg2rad($toLatitude);
        $latitudeDelta = $toLatitude - $fromLatitude;
        $longitudeDelta = deg2rad($toLongitude - $fromLongitude);

        $haversine = sin($latitudeDelta / 2) ** 2
            + cos($fromLatitude) * cos($toLatitude) * sin($longitudeDelta / 2) ** 2;

        return (int) round($earthRadius * 2 * atan2(sqrt($haversine), sqrt(1 - $haversine)));
    }
}
