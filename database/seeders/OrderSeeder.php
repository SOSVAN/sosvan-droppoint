<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Sender;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1,20) as $index) {
            Order::create([
                'pickup_city_id' => '1',
                'delivery_city_id' => '2',
                'price' => '5',
                'delivery_type_id' => '1',
                'pickup_id' => '1',
                'sender_id' => '2',
                'recipient_phone' => '45612312',
                'status' => 'Pending'
            ]);
        }
    }
}
