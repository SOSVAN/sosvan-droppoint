<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class BusinessSenderCreateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Business info only; user already exists
            'business_name' => 'required|string|max:255',
            'business_code' => 'required|string|max:50|unique:business_senders',
            'business_address' => 'required|string|max:255',
            'business_city' => 'required|string|max:100',
            'business_zip_code' => 'required|string|max:20',
            'vat_number' => 'nullable|string|max:50',
            'business_description' => 'nullable|string|max:1000',
            'business_type' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'business_name.required' => trans('frontend.business_name_required'),
            'business_name.string' => trans('frontend.business_name_string'),
            'business_name.max' => trans('frontend.business_name_max'),

            'business_code.required' => trans('frontend.business_code_required'),
            'business_code.string' => trans('frontend.business_code_string'),
            'business_code.max' => trans('frontend.business_code_max'),
            'business_code.unique' => trans('frontend.business_code_unique'),

            'business_address.required' => trans('frontend.business_address_required'),
            'business_address.string' => trans('frontend.business_address_string'),
            'business_address.max' => trans('frontend.business_address_max'),

            'business_city.required' => trans('frontend.business_city_required'),
            'business_city.string' => trans('frontend.business_city_string'),
            'business_city.max' => trans('frontend.business_city_max'),

            'business_zip_code.required' => trans('frontend.business_zip_code_required'),
            'business_zip_code.string' => trans('frontend.business_zip_code_string'),
            'business_zip_code.max' => trans('frontend.business_zip_code_max'),

            'vat_number.string' => trans('frontend.vat_number_string'),
            'vat_number.max' => trans('frontend.vat_number_max'),

            'business_description.string' => trans('frontend.business_description_string'),
            'business_description.max' => trans('frontend.business_description_max'),

            'business_type.string' => trans('frontend.business_type_string'),
            'business_type.max' => trans('frontend.business_type_max'),
        ];
    }
}


