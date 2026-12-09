<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\Order;

class PaymentResponse
{
    public function handle($data)
    {
        return $this->getResponse($data);
    }

    private function getResponse($data)
    {
        // First check Payment table
        $payment = Payment::where('order_id', $data)->first();

        if($payment) {
            $response = json_decode($payment->response);

            switch($response->status) {
                case 0:
                    return ['status' => 'failure'];
                    break;
                case 1:
                    return ['status' => 'success'];
                    break;   
            }
        }

        // If no payment record found, check Order status
        $order = Order::where(Order::COL_ORDER_REF, $data)->first();
        
        if($order) {
            // If order is not unpayed, it means payment was successful
            if($order->status !== Order::STATUS_UNPAYED) {
                return ['status' => 'success'];
            }
        }

        return null;
    }
}
