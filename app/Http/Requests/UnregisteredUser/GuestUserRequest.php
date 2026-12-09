<?php

namespace App\Http\Requests\UnregisteredUser;

use App\Models\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class GuestUserRequest extends FormRequest
{
    protected array $rules = [
        'data.*.pickup_city_id' => 'required',
        'data.*.price' => 'required',
        'data.*.pickup_id' => 'required',
        'data.*.item_price' => 'required',
        'data.*.order_description' => 'required',
        'data.*.order_type' => 'required|in:Personal,Business',
        'data.*.delivery_type' => 'required|in:drop_point,address',
        'data.*.sender_phone' => 'required'
    ];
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
        foreach ($this->request->all()['data'] as $index => $value) {
            if (!isset($value['delivery_type'])) {
                throw new BadRequestException('missing delivery type');
            }
            if ($value['delivery_type'] === 'drop_point') {
                $this->rules['data.'.$index.'.drop_off_id'] = 'required';
                
                // Check if udrop is selected
                if (isset($value['droppoint_type']) && $value['droppoint_type'] === 'udrop') {
                    // For udrop, udrop_size is required, order_weight is not required
                    $this->rules['data.'.$index.'.udrop_size'] = 'required';
                    $this->rules['data.'.$index.'.order_weight'] = 'nullable';
                } else {
                    // For regular drop_point, order_weight is required
                    $this->rules['data.'.$index.'.order_weight'] = 'required';
                }
                
                // delivery_city_id is not required anymore since it can be null for address delivery
            } else if ($value['delivery_type'] === 'address') {
                $this->rules['data.'.$index.'.drop_off_address'] = 'required';
                $this->rules['data.'.$index.'.drop_off_apartment'] = 'nullable|string|max:50';
                $this->rules['data.'.$index.'.delivery_city_name'] = 'required';
                $this->rules['data.'.$index.'.drop_off_zip_code'] = 'nullable|string|max:10';
                // For address delivery, order_weight is always required
                $this->rules['data.'.$index.'.order_weight'] = 'required';
            };
        }

        return $this->rules;
    }
}
