<?php

namespace App\Traits;

use App\Models\DeliveryType;

trait OrderFilterTrait
{
    public function getOrderQueryByFilter($query, $filter)
    {
        if (isset($filter['date_from'])) {
            $query->whereDate('created_at', '>=', $filter['date_from']);
        }
        if (isset($filter['date_to'])) {
            $query->whereDate('created_at', '<=', $filter['date_to']);
        }
        if (isset($filter['delivery_type'])) {
            foreach ($filter['delivery_type'] as $key => $value) {
                $delivery_type = DeliveryType::where('name', $value)->first();
                $query->where('delivery_type_id', $delivery_type->id);
            }
        }
        if (isset($filter['status'])) {
            $query->where(function ($q) use ($filter) {
                foreach ($filter['status'] as $key => $value) {
                    $q->orWhere('status', $value);
                }
            });
        }

        return $query;
    }
}
