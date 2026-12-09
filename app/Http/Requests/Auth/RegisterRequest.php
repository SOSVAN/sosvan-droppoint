<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\Console\Input\Input;

class RegisterRequest extends FormRequest
{
    protected array $rules = [
        'name' => 'required|string|max:30',
        'surname' => 'required|string|max:30',
        'phone' => 'required|numeric|regex:/^\+\d{1,20}$/',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => [
            'required',
            'min:8',
            'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/',
            'confirmed'
        ],
        'registration_type' => 'required|in:sender,driver,drop_point',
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = $this->rules;

        if ($this->request->get('registration_type') == 'driver') {
            $rules['driver_license_number'] = 'required|string|max:20';
            $rules['car_number'] = 'required|string|max:10';
            $rules['personal_code'] = 'required|numeric|digits:11';
        }
        if ($this->request->get('registration_type') == 'drop_point') {
            $rules['city'] = 'required|max:20';
            $rules['address'] = 'required|string|max:30';
            $rules['zip_code'] = 'required|string|max:10';
            $rules['type'] = 'required|in:drop_point,udrop';
        }

        return $rules;
    }
}
