<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class MarkUdropAsDeliveredRequest extends FormRequest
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
            'order_id' => 'required|integer|exists:orders,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'order_id.required' => 'Užsakymo ID yra privalomas.',
            'order_id.integer' => 'Užsakymo ID turi būti skaičius.',
            'order_id.exists' => 'Užsakymas su tokiu ID neegzistuoja.',
        ];
    }
}
