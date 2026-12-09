<?php

namespace App\Http\Requests\Order;

use App\Rules\ActiveRecipientCode;
use Illuminate\Foundation\Http\FormRequest;

class CompleteDeliveryToAddressByDriverRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'recipient_code' => ['required', 'string', new ActiveRecipientCode()],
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
            'recipient_code.required' => 'Gavėjo kodas yra privalomas.',
            'recipient_code.string' => 'Gavėjo kodas turi būti tekstas.',
        ];
    }
}
