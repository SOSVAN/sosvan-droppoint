<?php

namespace App\Observers;

use App\Models\Payment;

class PaymentObserver
{
    /**
     * Handle the Payment "creating" event.
     * Generate unique payment_ref before saving.
     */
    public function creating(Payment $payment): void
    {
        if (empty($payment->payment_ref)) {
            $payment->payment_ref = $this->generatePaymentRef();
        }
    }

    /**
     * Generate unique payment reference number in format ORD00000001
     */
    private function generatePaymentRef(): string
    {
        $latestPayment = Payment::latest('id')->first();

        if ($latestPayment && $latestPayment->payment_ref) {
            // Extract number from existing payment_ref (ORD00000001 -> 1)
            $lastNumber = (int) substr($latestPayment->payment_ref, 3);
        } else {
            // Start from 0 if no payments exist
            $lastNumber = 0;
        }

        $newNumber = $lastNumber + 1;

        // Format: ORD + 8 digits padded with zeros
        return 'ORD' . str_pad($newNumber, 8, '0', STR_PAD_LEFT);
    }
}

