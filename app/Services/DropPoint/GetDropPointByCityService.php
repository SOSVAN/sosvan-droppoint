<?php

namespace App\Services\DropPoint;

use App\Models\DropPoint;

class GetDropPointByCityService
{
    public function handle($city, $type = null)
    {
        return $this->getDropPointByCity($city, $type);
    }

    public function getDropPointByCity($city, $type = null)
    {
        $query = DropPoint::where('drop_points.city', $city->id)
            ->where('drop_points.is_active', 1)
            ->publiclyVisible()
            ->with(['cityRelation', 'user']);

        // Filter by type if specified
        if ($type) {
            $query->where('drop_points.type', $type);
        }

        // Sort by type: drop_point first, then udrop
        $query->orderByRaw("CASE WHEN type = 'drop_point' THEN 1 ELSE 2 END");

        return $query->get();
    }

}
