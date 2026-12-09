<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pricing;

class PricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing pricing data
        Pricing::truncate();
        
        // All pricing data with driver_price included
        $allPricing = [
            // Droppoint to Droppoint - Sender
            ['order' => 1, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '0-5kg', 'description' => '0 kg to 5 kg', 'min_value' => 0, 'max_value' => 5, 'price' => 5.00, 'driver_price' => 2.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 8.00, 'driver_price' => 3.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 13.00, 'driver_price' => 4.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 20.00, 'driver_price' => 5.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '20-30kg', 'description' => '20 kg to 30 kg', 'min_value' => 20, 'max_value' => 30, 'price' => 25.00, 'driver_price' => 8.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 30.00, 'driver_price' => 11.50],

            // Droppoint to Udrop - Sender
            ['order' => 1, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'sender', 'label' => 'XS', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 2.45, 'driver_price' => 1.20],
            ['order' => 2, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'sender', 'label' => 'S', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 3.45, 'driver_price' => 1.44],
            ['order' => 3, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'sender', 'label' => 'M', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 4.45, 'driver_price' => 2.30],
            ['order' => 4, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'sender', 'label' => 'L', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 5.45, 'driver_price' => 2.78],
            ['order' => 5, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'sender', 'label' => 'XL', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 6.45, 'driver_price' => 5.38],

            // Droppoint to Address - Sender
            ['order' => 1, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '0-1kg', 'description' => '0 kg to 1 kg', 'min_value' => 0, 'max_value' => 1, 'price' => 8.50, 'driver_price' => 7.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '1-5kg', 'description' => '1 kg to 5 kg', 'min_value' => 1, 'max_value' => 5, 'price' => 10.40, 'driver_price' => 8.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 11.60, 'driver_price' => 9.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 12.90, 'driver_price' => 10.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 17.00, 'driver_price' => 13.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '20-25kg', 'description' => '20 kg to 25 kg', 'min_value' => 20, 'max_value' => 25, 'price' => 20.30, 'driver_price' => 16.50],
            ['order' => 7, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '25-30kg', 'description' => '25 kg to 30 kg', 'min_value' => 25, 'max_value' => 30, 'price' => 22.50, 'driver_price' => 18.00],
            ['order' => 8, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 25.50, 'driver_price' => 20.50],

            // Office to Droppoint - Business Sender
            ['order' => 1, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '0-5kg', 'description' => '0 kg to 5 kg', 'min_value' => 0, 'max_value' => 5, 'price' => 5.00, 'driver_price' => 2.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 8.00, 'driver_price' => 3.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 13.00, 'driver_price' => 4.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 20.00, 'driver_price' => 5.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '20-30kg', 'description' => '20 kg to 30 kg', 'min_value' => 20, 'max_value' => 30, 'price' => 25.00, 'driver_price' => 8.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'office_to_droppoint', 'price_for' => 'business_sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 30.00, 'driver_price' => 11.50],

            // Office to Udrop - Business Sender
            ['order' => 1, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'office_to_udrop', 'price_for' => 'business_sender', 'label' => 'XS', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 2.45, 'driver_price' => 1.20],
            ['order' => 2, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'office_to_udrop', 'price_for' => 'business_sender', 'label' => 'S', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 3.45, 'driver_price' => 1.44],
            ['order' => 3, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'office_to_udrop', 'price_for' => 'business_sender', 'label' => 'M', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 4.45, 'driver_price' => 2.30],
            ['order' => 4, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'office_to_udrop', 'price_for' => 'business_sender', 'label' => 'L', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 5.45, 'driver_price' => 2.78],
            ['order' => 5, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'office_to_udrop', 'price_for' => 'business_sender', 'label' => 'XL', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 6.45, 'driver_price' => 5.38],

            // Office to Address - Business Sender
            ['order' => 1, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '0-1kg', 'description' => '0 kg to 1 kg', 'min_value' => 0, 'max_value' => 1, 'price' => 8.50, 'driver_price' => 7.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '1-5kg', 'description' => '1 kg to 5 kg', 'min_value' => 1, 'max_value' => 5, 'price' => 10.40, 'driver_price' => 8.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 11.60, 'driver_price' => 9.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 12.90, 'driver_price' => 10.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 17.00, 'driver_price' => 13.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '20-25kg', 'description' => '20 kg to 25 kg', 'min_value' => 20, 'max_value' => 25, 'price' => 20.30, 'driver_price' => 16.50],
            ['order' => 7, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '25-30kg', 'description' => '25 kg to 30 kg', 'min_value' => 25, 'max_value' => 30, 'price' => 22.50, 'driver_price' => 18.00],
            ['order' => 8, 'type' => 'weight', 'category' => 'address', 'route_type' => 'office_to_address', 'price_for' => 'business_sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 25.50, 'driver_price' => 20.50],

            // Droppoint to Droppoint - Business Sender (same prices as sender)
            ['order' => 1, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '0-5kg', 'description' => '0 kg to 5 kg', 'min_value' => 0, 'max_value' => 5, 'price' => 5.00, 'driver_price' => 2.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 8.00, 'driver_price' => 3.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 13.00, 'driver_price' => 4.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 20.00, 'driver_price' => 5.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '20-30kg', 'description' => '20 kg to 30 kg', 'min_value' => 20, 'max_value' => 30, 'price' => 25.00, 'driver_price' => 8.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'drop_point', 'route_type' => 'droppoint_to_droppoint', 'price_for' => 'business_sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 30.00, 'driver_price' => 11.50],

            // Droppoint to Udrop - Business Sender (same prices as sender)
            ['order' => 1, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'business_sender', 'label' => 'XS', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 2.45, 'driver_price' => 1.20],
            ['order' => 2, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'business_sender', 'label' => 'S', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 3.45, 'driver_price' => 1.44],
            ['order' => 3, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'business_sender', 'label' => 'M', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 4.45, 'driver_price' => 2.30],
            ['order' => 4, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'business_sender', 'label' => 'L', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 5.45, 'driver_price' => 2.78],
            ['order' => 5, 'type' => 'size', 'category' => 'udrop', 'route_type' => 'droppoint_to_udrop', 'price_for' => 'business_sender', 'label' => 'XL', 'description' => '8 x 18,5 x 61 cm', 'min_value' => null, 'max_value' => null, 'price' => 6.45, 'driver_price' => 5.38],

            // Droppoint to Address - Business Sender (same prices as sender)
            ['order' => 1, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '0-1kg', 'description' => '0 kg to 1 kg', 'min_value' => 0, 'max_value' => 1, 'price' => 8.50, 'driver_price' => 7.00],
            ['order' => 2, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '1-5kg', 'description' => '1 kg to 5 kg', 'min_value' => 1, 'max_value' => 5, 'price' => 10.40, 'driver_price' => 8.50],
            ['order' => 3, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '5-10kg', 'description' => '5 kg to 10 kg', 'min_value' => 5, 'max_value' => 10, 'price' => 11.60, 'driver_price' => 9.50],
            ['order' => 4, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '10-15kg', 'description' => '10 kg to 15 kg', 'min_value' => 10, 'max_value' => 15, 'price' => 12.90, 'driver_price' => 10.50],
            ['order' => 5, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '15-20kg', 'description' => '15 kg to 20 kg', 'min_value' => 15, 'max_value' => 20, 'price' => 17.00, 'driver_price' => 13.50],
            ['order' => 6, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '20-25kg', 'description' => '20 kg to 25 kg', 'min_value' => 20, 'max_value' => 25, 'price' => 20.30, 'driver_price' => 16.50],
            ['order' => 7, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '25-30kg', 'description' => '25 kg to 30 kg', 'min_value' => 25, 'max_value' => 30, 'price' => 22.50, 'driver_price' => 18.00],
            ['order' => 8, 'type' => 'weight', 'category' => 'address', 'route_type' => 'droppoint_to_address', 'price_for' => 'business_sender', 'label' => '30-40kg', 'description' => '30 kg to 40 kg', 'min_value' => 30, 'max_value' => 40, 'price' => 25.50, 'driver_price' => 20.50],
        ];

        // Insert all pricing data
        foreach ($allPricing as $pricing) {
            Pricing::create($pricing);
        }
    }
}