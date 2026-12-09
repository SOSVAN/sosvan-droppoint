<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\PayseraService;
use Illuminate\Http\Request;
use App\Services\Payment\PaymentResponse;
use App\Services\Payment\PayseraCallback;

class RedirectController extends Controller
{

    // @todo add check for price
    public function redirect(Request $request, PayseraService $service)
    {
        try {
            $res = $service->handle($request);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }

        return response()->json(['redirect_url' => $res]);
    }

    public function redirectBusiness(Request $request, PayseraService $service)
    {
        try {
            $paymentGuardResponse = $this->guardBusinessPaymentNotRequired($request);
            if ($paymentGuardResponse) {
                return $paymentGuardResponse;
            }

            $res = $service->handleBusiness($request);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }

        return response()->json(['redirect_url' => $res]);
    }

    public function callback(Request $request, PayseraCallback $service)
    {
        \Log::info('Paysera Callback Route Hit', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'all_params' => $request->all(),
            'data_param' => $request->input('data'),
            'headers' => $request->headers->all()
        ]);
        
        try {
            $service->handle($request->input('data'));
            \Log::info('Paysera Callback Completed Successfully');
        } catch (\Exception $e) {
            \Log::error('Paysera Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            // Paysera reikalauja 'OK' response net jei įvyko klaida
        }

        return 'OK';
    }

    public function callbackCheck(Request $request, PaymentResponse $service)
    {
        try {
            $res = $service->handle($request->input('orderid'));
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }

        return response()->json($res);
    }

    private function guardBusinessPaymentNotRequired(Request $request): ?\Illuminate\Http\JsonResponse
    {
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return null;
        }

        $order = Order::with('businessSender')->find($orderId);

        if (!$order) {
            return null;
        }

        $businessSender = auth()->user()?->businessSender;

        if (!$businessSender || (int) $order->business_sender_id !== (int) $businessSender->id) {
            return response()->json([
                'success' => false,
                'error' => 'forbidden_business_order',
            ], 403);
        }

        if ($order->status !== Order::STATUS_UNPAYED || $order->businessSender?->monthly_billing_enabled) {
            return response()->json([
                'success' => false,
                'error' => 'payment_not_required',
                'requires_payment' => false,
                'monthly_billing' => (bool) $order->businessSender?->monthly_billing_enabled,
            ], 409);
        }

        return null;
    }
}
