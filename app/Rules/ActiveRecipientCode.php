<?php

namespace App\Rules;

use App\Services\OrderCodes\RecipientCodeService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ActiveRecipientCode implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $recipientCodeService = app(RecipientCodeService::class);

        if (!is_string($value) || !$recipientCodeService->isValidFormat($value)) {
            $fail('Neteisingas gavėjo kodo formatas.');

            return;
        }

        if (!$recipientCodeService->findActiveOrderCode($value)) {
            $fail('Neteisingas gavėjo kodas.');
        }
    }
}
