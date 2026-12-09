<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class AppendAdditionalFilterRequest extends FormRequest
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
            'pickup_cities_ids' => 'array',
            'pickup_cities_ids.*' => 'exists:cities,id',
            'delivery_cities_ids' => 'array',
            'delivery_cities_ids.*' => 'exists:cities,id',
            'driver_id' => 'required|integer|exists:drivers,id',
            'delivery_type_id' => 'integer|exists:delivery_types,id'
        ];
    }
}
