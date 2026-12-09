<?php

namespace App\Services\DriverSettings;

use App\Models\DriverSetting;

class UpdateOrCreateSettingsService
{
    public function handle($request, $driver_id): void
    {
        $this->updateOrCreate($request, $driver_id);
    }

    private function updateOrCreate($request, $driver_id): void
    {
        $deliveryTypeIds = $request->input('delivery_type_ids');
        $deliveryTypeId = $request->input('delivery_type_id');
        
        // Jei naudojame delivery_type_ids, nustatyti delivery_type_id į pirmą elementą
        if (!empty($deliveryTypeIds) && is_array($deliveryTypeIds)) {
            $deliveryTypeId = $deliveryTypeIds[0]; // Pirmas elementas kaip pagrindinis
        }
        
        DriverSetting::updateOrCreate(
            ['driver_id' => $driver_id],
            [
                'delivery_type_id' => $deliveryTypeId,
                'delivery_type_ids' => $deliveryTypeIds,
                'pickup_cities' => $request->input('pickup_cities'),
                'delivery_cities' => $request->input('delivery_cities'),
                'pwa_notifications_enabled' => $request->input('pwa_notifications_enabled', true)
            ]
        );
    }
}
