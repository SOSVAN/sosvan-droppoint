<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\DriverSetting;

class GetOrdersWithAdditionalFilterService
{
    public function handle($request)
    {
        return $this->getOrders($request);
    }

    private function getOrders($request)
    {
        $settings = $this->getDriverSettings($request);
        $mergedSettings = $this->mergeCities($settings, $request);

        return $this->filterOrders($mergedSettings);
    }

    private function getDriverSettings($request)
    {
        return DriverSetting::where('driver_id', $request->input('driver_id'))->first();
    }

    private function mergeCities($settings, $request): array
    {
        $mergedPickupCities = array_unique(array_merge($settings->pickup_cities ?? [], $request->input('pickup_cities_ids') ?? []));

        $mergedDeliveryCities = array_unique(array_merge($settings->delivery_cities ?? [], $request->input('delivery_cities_ids') ?? []));

        $mergedDeliveryTypes = array_unique([$settings->delivery_type_id ?? '', $request->input('delivery_type_id')]);

        return compact('mergedPickupCities', 'mergedDeliveryCities', 'mergedDeliveryTypes');
    }

    private function filterOrders($mergedSettings)
    {
        return Order::filterByCities($mergedSettings['mergedPickupCities'], $mergedSettings['mergedDeliveryCities'])
            ->filterByDeliveryType($mergedSettings['mergedDeliveryTypes'])
            ->filterByStatus(Order::STATUS_READY_TO_PICK_UP)
            ->get();
    }
}
