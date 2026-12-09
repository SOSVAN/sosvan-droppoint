<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CityCode;

class CityCodesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get cities from database
        $cities = \App\Models\City::whereIn('name', ['Klaipėda', 'Kaunas', 'Vilnius'])->get();

        $deliveryTypes = [
            CityCode::DELIVERY_TYPE_DROP_POINT,
            CityCode::DELIVERY_TYPE_UDROP,
            CityCode::DELIVERY_TYPE_ADDRESS
        ];

        foreach ($cities as $city) {
            foreach ($deliveryTypes as $deliveryType) {
                // Check if already exists
                $existing = CityCode::where('city_name', $city->name)
                    ->where('delivery_type', $deliveryType)
                    ->first();

                if (!$existing) {
                    $codePrefix = $this->generateCodePrefix($city->name, $deliveryType);
                    
                    CityCode::create([
                        'city_id' => $city->id,
                        'city_name' => $city->name,
                        'code_prefix' => $codePrefix,
                        'delivery_type' => $deliveryType,
                        'last_number' => 0
                    ]);
                }
            }
        }
    }

    /**
     * Generate code prefix based on city name and delivery type
     */
    private function generateCodePrefix(string $cityName, string $deliveryType): string
    {
        // Get city prefix based on city name
        $cityPrefix = match($cityName) {
            'Klaipėda' => 'Kl',
            'Kaunas' => 'K',
            'Vilnius' => 'V',
            'Šiauliai' => 'Sl',
            'Panevėžys' => 'P',
            'Alytus' => 'Al',
            'Marijampolė' => 'M',
            'Mazeikiai' => 'Maz',
            'Jonava' => 'Jo',
            'Utena' => 'Ut',
            default => strtoupper(substr($cityName, 0, 2))
        };
        
        // Get delivery type suffix
        $deliverySuffix = match($deliveryType) {
            CityCode::DELIVERY_TYPE_DROP_POINT => 'd',
            CityCode::DELIVERY_TYPE_UDROP => 'u',
            CityCode::DELIVERY_TYPE_ADDRESS => 'n',
            default => 'n'
        };

        return $cityPrefix . $deliverySuffix;
    }
}
