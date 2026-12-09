<?php

namespace App\Http\Resources\DropPoint;

use App\Support\DropPointWorkHours;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DropPointResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'city' => $this->city,
            'city_name' => $this->cityRelation?->name ?? null,
            'address' => $this->address,
            'zip_code' => $this->zip_code,
            'drop_point_code' => $this->drop_point_code,
            'coordinates' => $this->coordinates,
            'work_hours' => $this->work_hours,
            'work_hours_days' => DropPointWorkHours::days($this->work_hours),
            'lunch_break' => DropPointWorkHours::lunch($this->work_hours),
            'accepted_shipment_types' => $this->shipmentTypes(),
            'photo' => $this->photoUrl(),
            'user_name' => $this->user ? $this->user->name : null,
            'user_phone' => $this->user ? $this->user->phone : null,
            'type' => $this->type,
        ];
    }
}
