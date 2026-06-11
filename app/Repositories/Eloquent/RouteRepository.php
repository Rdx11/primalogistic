<?php

namespace App\Repositories\Eloquent;

use App\Models\Route;
use Illuminate\Database\Eloquent\Collection;

class RouteRepository
{
    public function create(array $data): object
    {
        return Route::create($data);
    }

    public function findById(int $id): ?object
    {
        return Route::with(['order'])->find($id);
    }

    public function findByOrderId(int $orderId): ?object
    {
        return Route::where('order_id', $orderId)->first();
    }

    public function update(int $id, array $data): bool
    {
        return Route::where('id', $id)->update($data);
    }

    public function getAllRoutes(): Collection
    {
        return Route::with(['order'])->get();
    }

    public function findOptimalRoute(float $originLat, float $originLng, float $destLat, float $destLng): array
    {
        $distance = $this->calculateDistance($originLat, $originLng, $destLat, $destLng);
        
        $estimatedDuration = $distance / 50;

        return [
            'distance_km' => round($distance, 2),
            'estimated_duration_hours' => round($estimatedDuration, 2),
            'waypoints' => [],
        ];
    }

    private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
