<?php

namespace App\Traits;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

trait SmsTrait
{
    private $client;

    public function __construct() {
        $this->client = new Client();
    }

    public function sendMessage($message, $recipients): void
    {
        try {
            $this->client->request('GET', config('sms.host'), [
                'query' => [
                    'username' => config('sms.from'),
                    'password' => config('sms.password'),
                    'to' => $recipients,
                    'text' => $message,
                    'from' => config('sms.from')
                ]
            ]);
        } catch(\Exception $e) {
            Log::error($e);
        }
    }
}
