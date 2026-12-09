<?php

namespace App\Services\DriverSettings;

use App\Models\DriverSetting;

class GetDriverSettingsService
{
    public function handle($driver_id)
    {
        return $this->getDriverSettings($driver_id);
    }

    private function getDriverSettings($driver_id)
    {
        $settings = DriverSetting::where('driver_id', $driver_id)->first();
        
        // Jei nėra delivery_type_ids, bet yra delivery_type_id, konvertuoti
        if ($settings && !$settings->delivery_type_ids && $settings->delivery_type_id) {
            $settings->delivery_type_ids = [$settings->delivery_type_id];
        }
        
        return $settings;
    }
}
