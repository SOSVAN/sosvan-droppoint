<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class BusinessSenderRegisterRequest extends FormRequest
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
            // User information
            'name' => 'required|string|max:30',
            'surname' => 'required|string|max:30',
            'phone' => 'required|numeric|regex:/^\+\d{1,20}$/',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'min:8',
                'confirmed'
            ],
            
            // Business information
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

    /**
     * Get custom error messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            // User information
            'name.required' => trans('frontend.name_required'),
            'name.string' => trans('frontend.name_string'),
            'name.max' => trans('frontend.name_max'),
            
            'surname.required' => trans('frontend.surname_required'),
            'surname.string' => trans('frontend.surname_string'),
            'surname.max' => trans('frontend.surname_max'),
            
            'phone.required' => trans('frontend.phone_required'),
            'phone.numeric' => trans('frontend.phone_numeric'),
            'phone.regex' => trans('frontend.phone_invalid_characters'),
            
            'email.required' => trans('frontend.email_required'),
            'email.string' => trans('frontend.email_string'),
            'email.email' => trans('frontend.email_invalid'),
            'email.max' => trans('frontend.email_max'),
            'email.unique' => trans('frontend.email_unique'),
            
            'password.required' => trans('frontend.password_required'),
            'password.min' => trans('frontend.password_min'),
            'password.regex' => trans('frontend.password_regex'),
            'password.confirmed' => trans('frontend.password_confirmed'),
            
            // Business information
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
