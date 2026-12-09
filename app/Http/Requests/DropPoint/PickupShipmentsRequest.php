<?php

namespace App\Http\Requests\DropPoint;

use Illuminate\Foundation\Http\FormRequest;

class PickupShipmentsRequest extends FormRequest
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
            'driver_code' => 'required|string|exists:drivers,driver_code'
        ];
    }
}
