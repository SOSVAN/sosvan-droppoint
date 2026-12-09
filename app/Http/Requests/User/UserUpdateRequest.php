<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
        $rules =  [
            'name' => 'required|string|max:30',
            'surname' => 'required|string|max:30',
            'phone' => 'required|numeric|regex:/^\+\d{1,20}$/',
            'drop_point_data.address' => 'sometimes|string|max:255',
            'drop_point_data.city' => 'sometimes|string',
            'drop_point_data.zip_code' => 'sometimes|string',
            'dropPoint.work_hours' => 'sometimes|nullable|array',
            'dropPoint.work_hours.*' => ['nullable', 'string', 'max:20', 'regex:/^(-|\\d{1,2}:\\d{2}\\s*-\\s*\\d{1,2}:\\d{2})?$/'],
            'dropPoint.accepted_shipment_types' => 'sometimes|array|min:1',
            'dropPoint.accepted_shipment_types.*' => 'string|in:standard,non_standard',
            'drop_point_photo' => 'sometimes|image|mimes:jpg,jpeg,png,webp|max:5120',
            'business_data.business_name' => 'sometimes|string|max:255',
            'business_data.business_code' => 'sometimes|string|max:50',
            'business_data.business_phone' => 'sometimes|string|max:20',
            'business_data.business_address' => 'sometimes|string|max:255',
            'business_data.business_city' => 'sometimes|string|max:100',
            'business_data.business_zip_code' => 'sometimes|string|max:20',
            'business_data.vat_number' => 'sometimes|nullable|string|max:50',
            'business_data.company_registration_number' => 'sometimes|nullable|string|max:50',
            'business_data.pickup_preference' => 'sometimes|in:office,drop_point'
        ];

        if($this->request->get('email') != $this->user()->email) {
            return array_merge( $rules, [
                'email' => 'required|string|email|max:255|unique:users,email,' . $this->user()->id,
            ]);
        }

        return $rules;
    }
}
