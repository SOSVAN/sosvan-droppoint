<?php

namespace App\Traits;

use App\Models\Sender;
use App\Models\UnregisteredSender;
use App\Models\BusinessSender;
use Illuminate\Support\Facades\Log;

trait SenderEmailTrait
{
    /**
     * @throws \Exception
     */
    public function getSenderEmail($order)
    {
        // Be defensive: return empty string instead of throwing to avoid breaking flows
        if (!$order) {
            Log::info('Order is null in getSenderEmail');
            return '';
        }

        // If regular sender exists, use it
        if ($order->sender_id && $order->business_sender_id == null) {
            $sender = Sender::find($order->sender_id);
            if (!$sender) {
                Log::info('Sender not found');
                return '';
            }

            $user = $sender->user;
            if ($user && method_exists($user, 'hasRole') && $user->hasRole('Guest')) {
                $unregistered = UnregisteredSender::where('order_id', $order->id)->first();
                return $unregistered->sender_email ?? '';
            }

            return $user->email ?? '';
        }

        // Fallback for business orders which may not have sender_id
        if ($order->business_sender_id) {
            $business = BusinessSender::find($order->business_sender_id);
            if ($business && $business->user) {
                return $business->user->email ?? '';
            }
        }

        Log::info('No sender or business sender email found');
        return '';
    }
}
