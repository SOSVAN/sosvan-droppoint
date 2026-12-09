<?php

namespace App\Services\OrderCodes;

use App\Models\OrdersCodes;
use RuntimeException;

class RecipientCodeService
{
    public const CODE_LENGTH = 4;

    public const MAX_RANDOM_ATTEMPTS = 100;

    public function generateUniqueCode(): string
    {
        for ($attempt = 0; $attempt < self::MAX_RANDOM_ATTEMPTS; $attempt++) {
            $code = $this->randomCode();

            if (!$this->isCodeInUseByActiveOrder($code)) {
                return $code;
            }
        }

        for ($i = 0; $i <= 9999; $i++) {
            $code = str_pad((string) $i, self::CODE_LENGTH, '0', STR_PAD_LEFT);

            if (!$this->isCodeInUseByActiveOrder($code)) {
                return $code;
            }
        }

        throw new RuntimeException('Nepavyko sugeneruoti unikalaus gavėjo kodo. Bandykite vėliau.');
    }

    public function isCodeInUseByActiveOrder(string $code): bool
    {
        return OrdersCodes::query()
            ->where('recipient_code', $code)
            ->whereHas('order', fn ($query) => $query->whereRecipientCodeIsActive())
            ->exists();
    }

    public function findActiveOrderCode(string $recipientCode): ?OrdersCodes
    {
        return OrdersCodes::query()
            ->with(['order.deliveryType', 'order.driver'])
            ->where('recipient_code', $recipientCode)
            ->whereHas('order', fn ($query) => $query->whereRecipientCodeIsActive())
            ->first();
    }

    public function isValidFormat(string $code): bool
    {
        if (preg_match('/^\d{4}$/', $code)) {
            return true;
        }

        return (bool) preg_match('/^R\d{8}$/', $code);
    }

    private function randomCode(): string
    {
        return str_pad((string) random_int(0, 9999), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }
}
