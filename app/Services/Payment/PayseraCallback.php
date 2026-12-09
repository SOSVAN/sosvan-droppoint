<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Events\OrderPaymentEvent;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PayseraCallback
{
    public function handle($data)
    {
        Log::info('Paysera Callback: Starting callback processing', [
            'raw_data' => $data,
            'data_length' => strlen($data)
        ]);
        
        $this->getResponse($data);
        
        Log::info('Paysera Callback: Callback processing completed');
    }

    private function getResponse($data)
    {
        Log::info('Paysera Callback: Decoding data', [
            'encoded_data' => $data
        ]);
        
        $params = [];
        parse_str(base64_decode(strtr($data, ['-' => '+', '_' => '/'])), $params);
        
        Log::info('Paysera Callback: Decoded params', [
            'params_count' => count($params),
            'params' => $params,
            'available_keys' => array_keys($params)
        ]);
        
        if (!isset($params['status'])) {
            Log::error('Paysera Callback: status parameter missing', [
                'params' => $params,
                'available_keys' => array_keys($params)
            ]);
            return;
        }
        
        Log::info('Paysera Callback: Processing status', [
            'status' => $params['status'],
            'orderid' => $params['orderid'] ?? 'unknown',
            'amount' => $params['amount'] ?? 'unknown',
            'currency' => $params['currency'] ?? 'unknown'
        ]);
        
        switch($params['status']) {
            case 0:
                Log::info('Paysera Callback: Payment pending - saving response', [
                    'orderid' => $params['orderid'] ?? 'unknown',
                    'amount' => $params['amount'] ?? 'unknown'
                ]);
                $this->savePaymentResponse($params);
                break;
            case 1:
                Log::info('Paysera Callback: Payment completed - processing order', [
                    'orderid' => $params['orderid'] ?? 'unknown',
                    'amount' => $params['amount'] ?? 'unknown'
                ]);
                $this->savePaymentResponse($params);
                if (isset($params['orderid'])) {
                    $orders = Order::where(Order::COL_ORDER_REF, $params['orderid'])->get();
                    Log::info('Paysera Callback: Found orders for payment event', [
                        'orderid' => $params['orderid'],
                        'orders_count' => $orders->count(),
                        'order_ids' => $orders->pluck('id')->toArray()
                    ]);
                    foreach ($orders as $order) {
                        Log::info('Paysera Callback: Dispatching OrderPaymentEvent', [
                            'order_id' => $order->id,
                            'order_ref' => $order->order_id,
                            'current_status' => $order->status
                        ]);
                        OrderPaymentEvent::dispatch($order);
                    }
                }
                break;
            default:
                Log::warning('Paysera Callback: Unknown status - saving response anyway', [
                    'status' => $params['status'],
                    'orderid' => $params['orderid'] ?? 'unknown',
                    'all_params' => $params
                ]);
                $this->savePaymentResponse($params);
                break;
        }        
    }

    private function savePaymentResponse($params)
    {
        if (!isset($params['orderid'])) {
            Log::error('Paysera Callback: orderid parameter missing - cannot save payment', [
                'params' => $params,
                'available_keys' => array_keys($params)
            ]);
            return;
        }
        
        try {
            Log::info('Paysera Callback: Saving payment response', [
                'orderid' => $params['orderid'],
                'status' => $params['status'] ?? 'unknown',
                'amount' => $params['amount'] ?? 'unknown'
            ]);
            
            // Find all orders with this order_ref
            $orders = Order::where(Order::COL_ORDER_REF, $params['orderid'])->get();
            
            // Get payer info from first order
            $firstOrder = $orders->first();
            $businessSenderId = $firstOrder ? $firstOrder->business_sender_id : null;
            $senderId = $firstOrder ? $firstOrder->sender_id : null;
            $payerType = $businessSenderId ? 'business' : ($senderId ? 'sender' : 'guest');
            
            // Prepare order_info array with shipment_code and price
            $orderInfo = $orders->map(function($order) {
                return [
                    'code' => $order->shipment_code,
                    'price' => $order->price
                ];
            })->toArray();
            
            Log::info('Paysera Callback: Prepared order_info', [
                'orderid' => $params['orderid'],
                'business_sender_id' => $businessSenderId,
                'sender_id' => $senderId,
                'payer_type' => $payerType,
                'orders_count' => count($orderInfo),
                'order_info' => $orderInfo
            ]);
            
            $payment = Payment::create([
                Payment::COL_BUSINESS_SENDER_ID => $businessSenderId,
                Payment::COL_SENDER_ID => $senderId,
                Payment::COL_PAYER_TYPE => $payerType,
                Payment::COL_ORDER_ID => $params['orderid'],
                Payment::COL_PRICE => isset($params['amount']) ? ($params['amount'] / 100) : null,
                Payment::COL_ORDERS => json_encode($orderInfo),
                Payment::COL_RESPONSE => json_encode($params)
            ]);
            
            Log::info('Paysera Callback: Payment response saved successfully', [
                'payment_id' => $payment->id,
                'payment_ref' => $payment->payment_ref,
                'business_sender_id' => $businessSenderId,
                'sender_id' => $senderId,
                'payer_type' => $payerType,
                'orderid' => $params['orderid'],
                'orders_count' => count($orderInfo)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Paysera Callback: Failed to save payment response', [
                'orderid' => $params['orderid'],
                'error' => $e->getMessage(),
                'params' => $params
            ]);
        }
    }
}
