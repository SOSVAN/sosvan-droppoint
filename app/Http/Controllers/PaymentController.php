<?php

namespace App\Http\Controllers;

use App\Services\Payment\PaymentService;
use App\Services\Payment\BusinessPaymentService;
use App\Models\Order;
use App\Models\Payment;
use App\Events\OrderPaymentEvent;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function initiatePayment(Request $request, PaymentService $service): \Illuminate\Http\JsonResponse
    {
        try {
            $result = $service->handle($request);
            if ($result && isset($result['checkout_url'])) {
                return response()->json([
                    'success' => true,
                    'checkout_url' => $result['checkout_url']
                ]);
            } else {
                return response()->json(['success' => false, 'error' => 'Failed to create checkout session']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile()]);
        }
    }

    public function initiateBusinessPayment(Request $request, BusinessPaymentService $service): \Illuminate\Http\JsonResponse
    {
        try {
            $paymentGuardResponse = $this->guardBusinessPaymentNotRequired($request);
            if ($paymentGuardResponse) {
                return $paymentGuardResponse;
            }

            $result = $service->handle($request);
            if ($result && isset($result['checkout_url'])) {
                return response()->json([
                    'success' => true,
                    'checkout_url' => $result['checkout_url']
                ]);
            } else {
                return response()->json(['success' => false, 'error' => 'Failed to create checkout session']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile()]);
        }
    }

    public function paymentSuccess(Request $request)
    {
        $orderId = $request->get('order_id');
        $token = $request->get('token');
        $sessionId = $request->get('session_id');
        $draftId = $request->get('draft_id');

        \Log::info('Stripe paymentSuccess called', [
            'order_id' => $orderId,
            'token' => $token,
            'session_id' => $sessionId,
            'request_data' => $request->all()
        ]);

        // Validate token
        if (!$this->validateOrderToken($orderId, $token)) {
            \Log::warning('Invalid token for order', [
                'order_id' => $orderId,
                'token' => $token
            ]);
            return redirect('/sender/order-failed?error=invalid_token');
        }

        // Validate Stripe session if session_id is provided
        if ($sessionId) {
            if (!$this->validateStripeSession($sessionId, $orderId)) {
                \Log::warning('Invalid Stripe session', [
                    'session_id' => $sessionId,
                    'order_id' => $orderId
                ]);
                return redirect('/sender/order-failed?error=invalid_session');
            }
        }

        if ($orderId) {
            // Tik jei turime session_id ir Stripe patvirtina mokėjimą - siunčiame SMS
            if ($sessionId && $this->validateStripeSession($sessionId, $orderId)) {
                // Atnaujiname užsakymo statusą tik jei tikrai apmokėta
                $orders = Order::where(Order::COL_ORDER_REF, $orderId)->get();

                \Log::info('Orders found for paymentSuccess - payment confirmed', [
                    'order_id' => $orderId,
                    'orders_count' => $orders->count(),
                    'orders_statuses_before' => $orders->pluck('status')->toArray()
                ]);

                // Create Payment record with order_info
                try {
                    Stripe::setApiKey(config("stripe.secret_key"));
                    $session = Session::retrieve($sessionId);

                    // Get sender_id from first order
                    $firstOrder = $orders->first();
                    $senderId = ($firstOrder && $firstOrder->sender_id !== 1)
                        ? $firstOrder->sender_id
                        : null;


                    // Prepare order_info array
                    $orderInfo = $orders->map(function ($order) {
                        return [
                            'code' => $order->shipment_code,
                            'price' => $order->price
                        ];
                    })->toArray();

                    Payment::create([
                        Payment::COL_BUSINESS_SENDER_ID => null,
                        Payment::COL_SENDER_ID => $senderId,
                        Payment::COL_PAYER_TYPE => $senderId ? 'sender' : 'guest',
                        Payment::COL_ORDER_ID => $orderId,
                        Payment::COL_PRICE => $session->amount_total / 100,
                        Payment::COL_ORDERS => json_encode($orderInfo),
                        Payment::COL_RESPONSE => json_encode([
                            'stripe_session_id' => $sessionId,
                            'payment_status' => $session->payment_status
                        ])
                    ]);

                    \Log::info('Stripe Payment record created', [
                        'order_ref' => $orderId,
                        'sender_id' => $senderId,
                        'payer_type' => $senderId ? 'sender' : 'guest',
                        'orders_count' => count($orderInfo)
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to create Payment record', [
                        'order_ref' => $orderId,
                        'error' => $e->getMessage()
                    ]);
                }

                foreach ($orders as $order) {
                    \Log::info('Dispatching OrderPaymentEvent - payment confirmed', [
                        'order_id' => $order->id,
                        'order_ref' => $order->order_id,
                        'status_before' => $order->status
                    ]);
                    OrderPaymentEvent::dispatch($order);
                }
            } else {
                \Log::info('Payment success called but no valid session - not processing payment', [
                    'order_id' => $orderId,
                    'session_id' => $sessionId
                ]);
            }

            // Redirect'ina į frontend success puslapį su token'u
            return redirect('/stripe-process-payment?order_id=' . $orderId . '&token=' . $token);
        }

        return redirect('/sender/order-failed');
    }

    public function paymentCancel(Request $request)
    {
        $orderId = $request->get('order_id');
        $token = $request->get('token');

        // Validate token
        if (!$this->validateOrderToken($orderId, $token)) {
            return redirect('/sender/order-failed?error=invalid_token');
        }

        return redirect('/sender/order-failed?order_id=' . $orderId);
    }

    public function businessPaymentSuccess(Request $request)
    {
        $orderId = $request->get('order_id');
        $token = $request->get('token');
        $sessionId = $request->get('session_id');

        \Log::info('Stripe businessPaymentSuccess called', [
            'order_id' => $orderId,
            'token' => $token,
            'session_id' => $sessionId,
            'request_data' => $request->all()
        ]);

        // Validate token
        if (!$this->validateBusinessOrderToken($orderId, $token)) {
            \Log::warning('Invalid token for business order', [
                'order_id' => $orderId,
                'token' => $token
            ]);
            return redirect('/business-create-order?error=invalid_token');
        }

        // Validate Stripe session if session_id is provided
        if ($sessionId) {
            if (!$this->validateStripeSession($sessionId, $orderId)) {
                \Log::warning('Invalid Stripe session for business order', [
                    'session_id' => $sessionId,
                    'order_id' => $orderId
                ]);
                return redirect('/business-create-order?error=invalid_session');
            }
        }

        if ($orderId) {
            // Tik jei turime session_id ir Stripe patvirtina mokėjimą - siunčiame SMS
            if ($sessionId && $this->validateStripeSession($sessionId, $orderId)) {
                // Atnaujiname verslo užsakymų statusą tik jei tikrai apmokėta
                $order = Order::find($orderId);
                if ($order) {
                    $businessSenderId = $order->business_sender_id;
                    $recentOrders = Order::where('business_sender_id', $businessSenderId)
                        ->where('created_at', '>=', now()->subMinutes(5))
                        ->where('status', Order::STATUS_UNPAYED)
                        ->get();

                    \Log::info('Business orders found for paymentSuccess - payment confirmed', [
                        'order_id' => $orderId,
                        'business_sender_id' => $businessSenderId,
                        'orders_count' => $recentOrders->count()
                    ]);

                    // Create Payment record with order_info
                    try {
                        Stripe::setApiKey(config("stripe.secret_key"));
                        $session = Session::retrieve($sessionId);

                        // Prepare order_info array
                        $orderInfo = $recentOrders->map(function ($order) {
                            return [
                                'code' => $order->shipment_code,
                                'price' => $order->price
                            ];
                        })->toArray();

                        Payment::create([
                            Payment::COL_BUSINESS_SENDER_ID => $businessSenderId,
                            Payment::COL_SENDER_ID => null,
                            Payment::COL_PAYER_TYPE => 'business',
                            Payment::COL_ORDER_ID => $order->order_id,
                            Payment::COL_PRICE => $session->amount_total / 100,
                            Payment::COL_ORDERS => json_encode($orderInfo),
                            Payment::COL_RESPONSE => json_encode([
                                'stripe_session_id' => $sessionId,
                                'payment_status' => $session->payment_status
                            ])
                        ]);

                        \Log::info('Stripe Business Payment record created', [
                            'business_sender_id' => $businessSenderId,
                            'order_ref' => $order->order_id,
                            'orders_count' => count($orderInfo)
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Failed to create Business Payment record', [
                            'order_id' => $orderId,
                            'error' => $e->getMessage()
                        ]);
                    }

                    foreach ($recentOrders as $orderToUpdate) {
                        \Log::info('Dispatching OrderPaymentEvent for business order - payment confirmed', [
                            'order_id' => $orderToUpdate->id,
                            'order_ref' => $orderToUpdate->order_id,
                            'status_before' => $orderToUpdate->status
                        ]);
                        OrderPaymentEvent::dispatch($orderToUpdate);
                    }
                }
            } else {
                \Log::info('Business payment success called but no valid session - not processing payment', [
                    'order_id' => $orderId,
                    'session_id' => $sessionId
                ]);
            }

            // Redirect'ina į frontend success puslapį su token'u
            $draftQuery = $draftId ? '&draft_id=' . urlencode((string) $draftId) : '';

            return redirect('/business/stripe-process-payment?order_id=' . $orderId . '&token=' . $token . $draftQuery);
        }

        return redirect('/business-create-order');
    }

    public function businessPaymentCancel(Request $request)
    {
        $orderId = $request->get('order_id');
        $token = $request->get('token');
        $draftId = $request->get('draft_id');

        // Validate token
        if (!$this->validateBusinessOrderToken($orderId, $token)) {
            return redirect('/business-create-order?error=invalid_token');
        }

        $draftQuery = $draftId ? '&draft_id=' . urlencode((string) $draftId) : '';

        return redirect('/business-create-order?cancelled=true' . $draftQuery);
    }

    public function confirmPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $token = $request->input('token');

        \Log::info('Stripe confirmPayment called', [
            'order_id' => $orderId,
            'token' => $token,
            'request_data' => $request->all()
        ]);

        // Validate token
        if (!$this->validateOrderToken($orderId, $token)) {
            \Log::warning('Invalid token for confirmPayment', [
                'order_id' => $orderId,
                'token' => $token
            ]);
            return response()->json(['status' => 'failure', 'error' => 'Invalid token']);
        }

        if ($orderId) {
            // Check if order exists and is paid (status changed from UNPAYED to PENDING)
            $orders = Order::where(Order::COL_ORDER_REF, $orderId)->get();

            \Log::info('Orders found for confirmPayment', [
                'order_id' => $orderId,
                'orders_count' => $orders->count(),
                'orders_statuses' => $orders->pluck('status')->toArray()
            ]);

            if ($orders->count() > 0) {
                $isPaid = $orders->every(function ($order) {
                    return $order->status !== Order::STATUS_UNPAYED;
                });

                \Log::info('Payment confirmation result', [
                    'order_id' => $orderId,
                    'is_paid' => $isPaid
                ]);

                if ($isPaid) {
                    return response()->json(['status' => 'success']);
                }
            }
        }

        \Log::warning('Payment confirmation failed', [
            'order_id' => $orderId,
            'reason' => 'No orders found or orders still unpaid'
        ]);

        return response()->json(['status' => 'failure']);
    }

    public function confirmBusinessPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $token = $request->input('token');

        \Log::info('Stripe confirmBusinessPayment called', [
            'order_id' => $orderId,
            'token' => $token,
            'request_data' => $request->all()
        ]);

        // Validate token
        if (!$this->validateBusinessOrderToken($orderId, $token)) {
            \Log::warning('Invalid token for confirmBusinessPayment', [
                'order_id' => $orderId,
                'token' => $token
            ]);
            return response()->json(['status' => 'failure', 'error' => 'Invalid token']);
        }

        if ($orderId) {
            // Check if business order exists and is paid (status changed from UNPAYED to PENDING)
            $order = Order::find($orderId);

            \Log::info('Business order found for confirmPayment', [
                'order_id' => $orderId,
                'order_exists' => $order ? true : false,
                'order_status' => $order ? $order->status : null
            ]);

            if ($order && $order->status !== Order::STATUS_UNPAYED) {
                return response()->json(['status' => 'success']);
            }
        }

        return response()->json(['status' => 'failure']);
    }

    /**
     * Validate order access token
     */
    private function validateOrderToken($orderId, $token): bool
    {
        if (!$orderId || !$token) {
            return false;
        }

        $cachedToken = \Cache::get("order_access_token_{$orderId}");
        return $cachedToken === $token;
    }

    /**
     * Validate Stripe session
     */
    private function validateStripeSession($sessionId, $orderId): bool
    {
        try {
            Stripe::setApiKey(config('stripe.secret_key'));

            $session = Session::retrieve($sessionId);

            \Log::info('Stripe session validation', [
                'session_id' => $sessionId,
                'session_payment_status' => $session->payment_status,
                'session_amount_total' => $session->amount_total,
                'order_id' => $orderId
            ]);

            // Check if session is paid
            if ($session->payment_status !== 'paid') {
                \Log::warning('Stripe session not paid', [
                    'session_id' => $sessionId,
                    'payment_status' => $session->payment_status
                ]);
                return false;
            }

            return true;

        } catch (\Exception $e) {
            \Log::error('Stripe session validation failed', [
                'session_id' => $sessionId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Validate business order access token
     */
    private function validateBusinessOrderToken($orderId, $token): bool
    {
        if (!$orderId || !$token) {
            return false;
        }

        $cachedToken = \Cache::get("business_order_access_token_{$orderId}");
        return $cachedToken === $token;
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
