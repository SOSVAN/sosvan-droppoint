<?php

namespace App\Http\Resources\Driver;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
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
            'driver_license_number' => $this->driver_license_number,
            'car_number' => $this->car_number,
            'personal_code' => $this->personal_code,
            'driver_code' => $this->driver_code,
            'bank_account_number' => $this->bank_account_number,
            'is_driver_license_valid' => $this->is_driver_license_valid,
            'bonus' => $this->bonus,
            'user' => [
                'name' => $this->user->name,
                'surname' => $this->user->surname,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
        ];
    }
}
