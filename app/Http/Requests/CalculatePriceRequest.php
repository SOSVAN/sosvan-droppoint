<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculatePriceRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'weight' => 'nullable|numeric|min:0|max:9999',
            'delivery_type' => 'required|string|in:drop_point,address,udrop',
            'pickup_type' => 'nullable|string|in:drop_point,office',
            'droppoint_type' => 'nullable|string|in:drop_point,udrop',
            'udrop_size' => 'nullable|string',
        ];
    }
}
