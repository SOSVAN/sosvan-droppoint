<?php

namespace App\Services\Payment;

use App\Events\OrderPaymentEvent;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Order\CreateOrderService;
use Log;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class BusinessPaymentService
{
    /**
     * @throws ApiErrorException
     * @throws \Exception
     */
    public function handle($data): array
    {
        return $this->initiateBusinessPayment($data);
    }

    /**
     * @throws ApiErrorException
     * @throws \Exception
     */
    private function initiateBusinessPayment($data)
    {
        Stripe::setApiKey(config("stripe.secret_key"));

        // Get order data from database using order_id
        $orderId = $data->input('order_id');
        $order = Order::with('businessSender')->find($orderId);
        
        if (!$order) {
            throw new \Exception('Užsakymas nerastas.');
        }
        
        $businessSender = auth()->user()?->businessSender;

        if (!$businessSender || (int) $order->business_sender_id !== (int) $businessSender->id) {
            throw new \Exception('Neturite teisės apmokėti šio verslo užsakymo.');
        }

        // Validate business order pricing using database data
        // Check if this is an udrop order
        $isUdropOrder = $order->orderDetails && $order->orderDetails->udrop_size;
        
        if ($isUdropOrder) {
            // For udrop orders, validate the size and price
            if (!$order->orderDetails->udrop_size) {
                throw new \Exception('Udrop dydis yra privalomas.');
            }
            
            // Get the pricing from database for this udrop size (business_sender)
            $udropPricing = \App\Models\Pricing::where('type', 'size')
                ->where('category', 'udrop')
                ->where('id', $order->orderDetails->udrop_size)
                ->where('price_for', 'business_sender')
                ->where('is_active', true)
                ->first();
            
            if (!$udropPricing) {
                throw new \Exception('Neteisingas udrop dydis.');
            }
            
            // Check if the submitted price matches the pricing table
            if ($order->price != $udropPricing->price) {
                throw new \Exception('Kaina neatitinka pasirinkto udrop dydžio kainos. Tikėtina kaina: ' . $udropPricing->price . '€');
            }
        } else {
            // For weight-based orders, validate using business pricing
            $createOrderService = app(CreateOrderService::class);
            $delivery = \App\Models\DeliveryType::find($order->delivery_type_id);
            
            // Prepare order data with order_weight from OrderDetails
            $orderData = $order->toArray();
            if ($order->orderDetails) {
                $orderData['order_weight'] = $order->orderDetails->order_weight;
            }
            
            $routeType = $createOrderService->determineRouteType($orderData, $delivery);
            $price = $createOrderService->calculateBusinessPrice($orderData, $routeType, $isUdropOrder);
            
            // Debug information
            \Log::info('BusinessPaymentService price validation', [
                'order_id' => $order->id,
                'calculated_price' => $price,
                'order_price' => $order->price,
                'order_weight' => $orderData['order_weight'] ?? 'not_set',
                'route_type' => $routeType,
                'delivery_type_id' => $order->delivery_type_id
            ]);
            
            if($price != $order->price) {
                throw new \Exception("Įvyko kainos nesutapimas. Apskaičiuota kaina: {$price}€, užsakymo kaina: {$order->price}€. Prašome patikrinti kiekį ir kainą.");
            }
        }

        try {
            // Generate access token for this order
            $accessToken = \Illuminate\Support\Str::random(32);
            $orderId = $data->input('order_id');
            $draftId = $data->input('draft_id');
            $draftQuery = $draftId ? '&draft_id=' . urlencode((string) $draftId) : '';
            
            // Store token in cache for 1 hour
            \Cache::put("business_order_access_token_{$orderId}", $accessToken, 3600);
            
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => ['name' => 'Verslo užsakymas'],
                        'unit_amount' => $data->input('price') * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                // Email will be collected on Stripe Checkout page
                'success_url' => url('/api/business/payment/success?order_id=' . $orderId . '&token=' . $accessToken . $draftQuery . '&session_id={CHECKOUT_SESSION_ID}'),
                'cancel_url' => url('/api/business/payment/cancel?order_id=' . $orderId . '&token=' . $accessToken . $draftQuery),
            ]);

            return ['checkout_url' => $session->url];
        } catch (\Exception $e) {
            \Log::error('Stripe Business Session creation failed: ' . $e->getMessage());
            throw new \Exception('Failed to create Stripe checkout session: ' . $e->getMessage());
        }
    }
}
