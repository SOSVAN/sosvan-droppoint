<?php

namespace App\Http\Requests\Order;

use App\Models\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    protected array $rules = [
        'pickup_city_id' => 'required',
        'delivery_city_id' => 'required',
        'pickup_id' => 'required',
        'status' => 'string',
        'delivery_type_id' => 'required'
    ];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $delivery_type = DeliveryType::find($this->request->get('delivery_type_id'));

        if ($delivery_type->name === 'drop_point') {
            $this->rules['drop_off_id'] = 'required';
        };
        if ($delivery_type->name === 'address') {
            $this->rules['drop_off_address'] = 'required';
            $this->rules['drop_off_apartment'] = 'nullable|string|max:50';
        };

        return $this->rules;
    }
}
