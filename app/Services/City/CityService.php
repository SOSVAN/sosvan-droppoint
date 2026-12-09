<?php

namespace App\Services\City;

use App\Models\City;

class CityService
{
    public function handle($data)
    {
        return $this->getOrCreateCity($data);
    }

    private function getOrCreateCity($data)
    {
        if($city = City::where('name', $data)->first()) {
            return $city->id;
        }

        $city = City::create([
            City::COL_NAME => $data
        ]);

        return $city->id;
    }
}
