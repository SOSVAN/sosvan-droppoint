<?php

namespace App\Http\Requests\Sosvan\User;

use Illuminate\Foundation\Http\FormRequest;

class UserCreateWithoutHashRequest extends FormRequest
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
            'email' => 'required|email',
            'surname' => 'required|string',
            'name' => 'required|string',
            'password' => 'required|string',
            'phone' => 'required|string',
        ];
    }
}
