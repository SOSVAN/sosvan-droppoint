<?php

namespace App\Http\Resources\BusinessSender;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessSenderResource extends JsonResource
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
            'business_name' => $this->business_name,
            'business_code' => $this->business_code,
            'business_phone' => $this->business_phone,
            'business_address' => $this->business_address,
            'business_city' => $this->business_city,
            'business_zip_code' => $this->business_zip_code,
            'vat_number' => $this->vat_number,
            'company_registration_number' => $this->company_registration_number,
            'business_description' => $this->business_description,
            'business_type' => $this->business_type,
            'is_active' => $this->is_active,
            'admin_verified' => $this->admin_verified,
            'monthly_billing_enabled' => $this->monthly_billing_enabled,
            'admin_verified_at' => $this->admin_verified_at,
            'bonus' => $this->bonus,
            'pickup_preference' => $this->pickup_preference,
        ];
    }
}
