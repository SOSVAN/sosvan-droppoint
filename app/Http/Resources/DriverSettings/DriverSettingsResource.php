<?php

namespace App\Http\Resources\DriverSettings;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverSettingsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'pickup_cities' => $this->pickup_cities ?? null,
            'delivery_cities' => $this->delivery_cities ?? null,
            'delivery_type_id' => $this->delivery_type_id ?? null,
            'delivery_type_ids' => $this->delivery_type_ids ?? null,
            'pwa_notifications_enabled' => (bool) ($this->pwa_notifications_enabled ?? true),
        ];
    }
}
