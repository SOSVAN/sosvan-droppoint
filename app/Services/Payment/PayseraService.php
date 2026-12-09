<?php

namespace App\Services\Payment;
use App\Models\Order;
use WebToPay;
use Illuminate\Support\Facades\Log;

class PayseraService
{
    public function handle($data)
    {
        return $this->initiatePayment($data);
    }

    private function initiatePayment($data)
    {
        $acceptUrl = 'https://droppoint.sosvan.lt/process-payment';
        $cancelUrl = 'https://droppoint.sosvan.lt/cancel-payment';
        $callbackUrl = 'https://droppoint.sosvan.lt/api/paysera/callback';
        
        Log::info('Paysera Payment URLs:', [
            'accepturl' => $acceptUrl,
            'cancelurl' => $cancelUrl,
            'callbackurl' => $callbackUrl,
            'order_id' => $data->input('order_id'),
            'amount' => $data->input('price') * 100
        ]);
        
        $request = WebToPay::buildRequest([
            'projectid' => config('paysera.id'),
            'sign_password' => config('paysera.password'),
            'orderid' => $data->input('order_id'),
            'amount' => $data->input('price') * 100,
            'currency' => 'EUR',
            'country' => 'LT',
            'accepturl' => $acceptUrl,
            'cancelurl' => $cancelUrl,
            'callbackurl' => $callbackUrl,
            'p_email' => $data->input('email'),
            'test' => 0,
        ]);

        $finalUrl = config('paysera.url') . http_build_query($request);
        Log::info('Paysera Final URL:', ['url' => $finalUrl]);
        
        return $finalUrl;
    }

    public function handleBusiness($data)
    {
        return $this->initiateBusinessPayment($data);
    }

    private function initiateBusinessPayment($data)
    {
        $draftId = $data->input('draft_id');
        $draftQuery = $draftId ? '?draft_id=' . urlencode((string) $draftId) : '';
        $acceptUrl = 'https://droppoint.sosvan.lt/business/stripe-process-payment' . $draftQuery;
        $cancelUrl = 'https://droppoint.sosvan.lt/business/cancel-payment' . $draftQuery;
        $callbackUrl = 'https://droppoint.sosvan.lt/api/paysera/callback';
        
        $order = Order::with('businessSender.user')->find($data->input('order_id'));
        $businessSender = auth()->user()?->businessSender;

        if (!$order || !$businessSender || (int) $order->business_sender_id !== (int) $businessSender->id) {
            throw new \Exception('Neturite teisės apmokėti šio verslo užsakymo.');
        }

        $userEmail = auth()->user()?->email ?: $order->businessSender?->user?->email;

        if (!$userEmail) {
            throw new \Exception('Nepavyko nustatyti verslo siuntejo el. pasto.');
        }
        
        Log::info('Paysera Business Payment URLs:', [
            'accepturl' => $acceptUrl,
            'cancelurl' => $cancelUrl,
            'callbackurl' => $callbackUrl,
            'order_id' => $data->input('order_id'),
            'amount' => $data->input('price') * 100,
            'user_email' => $userEmail
        ]);
        
        $request = WebToPay::buildRequest([
            'projectid' => config('paysera.id'),
            'sign_password' => config('paysera.password'),
            'orderid' => $data->input('order_id'),
            'amount' => $data->input('price') * 100,
            'currency' => 'EUR',
            'country' => 'LT',
            'accepturl' => $acceptUrl,
            'cancelurl' => $cancelUrl,
            'callbackurl' => $callbackUrl,
            'p_email' => $userEmail, // Use authenticated user's email
            'test' => 0,
        ]);

        $finalUrl = config('paysera.url') . http_build_query($request);
        Log::info('Paysera Business Final URL:', ['url' => $finalUrl]);
        
        return $finalUrl;
    }
}
