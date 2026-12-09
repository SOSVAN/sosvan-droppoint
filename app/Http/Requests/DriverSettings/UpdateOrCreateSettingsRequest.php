<?php

namespace App\Http\Requests\DriverSettings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrCreateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'driver_id' => 'required',
            'delivery_type_id' => 'nullable|exists:delivery_types,id',
            'delivery_type_ids' => 'nullable|array',
            'delivery_type_ids.*' => 'exists:delivery_types,id',
            'pickup_cities' => 'array',
            'delivery_cities' => 'array',
            'pwa_notifications_enabled' => 'boolean'
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Bent vienas iš delivery_type_id arba delivery_type_ids turi būti pateiktas
            if (empty($this->delivery_type_id) && empty($this->delivery_type_ids)) {
                $validator->errors()->add('delivery_type_id', 'The delivery type id field is required.');
            }
        });
    }
}
