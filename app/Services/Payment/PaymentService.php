<?php

namespace App\Services\Payment;
use App\Events\OrderPaymentEvent;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Services\Order\CreateOrderService;
use Log;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class PaymentService
{
    public function handle($data): array
    {
        return $this->initiatePayment($data);
    }

    /**
     * @throws ApiErrorException
     * @throws \Exception
     */
    private function initiatePayment($data)
    {
        Stripe::setApiKey(config("stripe.secret_key"));

        // check price fails.
        foreach ($data['data'] as $orderData) {
            // Check if this is an udrop order
            $isUdropOrder = isset($orderData['droppoint_type']) && $orderData['droppoint_type'] === 'udrop';
            
            if ($isUdropOrder) {
                // For udrop orders, validate the size and price
                if (!isset($orderData['udrop_size']) || empty($orderData['udrop_size'])) {
                    throw new \Exception('Udrop dydis yra privalomas.');
                }
                
                // Get the pricing from database for this udrop size
                $udropPricing = \App\Models\Pricing::where('type', 'size')
                    ->where('category', 'udrop')
                    ->where('id', $orderData['udrop_size'])
                    ->where('is_active', true)
                    ->first();
                
                if (!$udropPricing) {
                    throw new \Exception('Neteisingas LP EXPRESS dydis.');
                }
                
                // Check if the submitted price matches the pricing table
                if ($orderData['price'] != $udropPricing->price) {
                    throw new \Exception('Kaina neatitinka pasirinkto LP EXPRESS dydžio kainos. Tikėtina kaina: ' . $udropPricing->price . '€');
                }
            } else {
                // For regular orders, calculate price based on weight using Pricing model
                $createOrderService = app(CreateOrderService::class);
                $delivery = \App\Models\DeliveryType::whereName($orderData['delivery_type'])->first();
                $routeType = $createOrderService->determineRouteType($orderData, $delivery);
                $price = $createOrderService->calculatePrice($orderData, $routeType, false);
                
                if($price != $orderData['price']) {
                    throw new \Exception('Įvyko kainos nesutapimas. Prašome patikrinti kiekį ir kainą.');
                }
            }
        }

        try {
            // Generate access token for this order
            $accessToken = \Illuminate\Support\Str::random(32);
            $orderId = $data->input('order_id');
            
            // Store token in cache for 1 hour
            \Cache::put("order_access_token_{$orderId}", $accessToken, 3600);
            
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => ['name' => 'Užsakymas'],
                        'unit_amount' => $data->input('price') * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                // Email will be collected on Stripe Checkout page
                'success_url' => url('/api/payment/success?order_id=' . $orderId . '&token=' . $accessToken . '&session_id={CHECKOUT_SESSION_ID}'),
                'cancel_url' => url('/api/payment/cancel?order_id=' . $orderId . '&token=' . $accessToken),
            ]);

            return ['checkout_url' => $session->url];
        } catch (\Exception $e) {
            \Log::error('Stripe Session creation failed: ' . $e->getMessage());
            throw new \Exception('Failed to create Stripe checkout session: ' . $e->getMessage());
        }
    }

}
