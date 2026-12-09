<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class GetAllDriverOrdersRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filter.date_from' => 'string',
            'filter.date_to' => 'string',
            'filter.delivery_type' => 'array',
            'filter.status' => 'array',
        ];
    }
}
