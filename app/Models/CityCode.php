<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CityCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id',
        'city_name',
        'code_prefix',
        'delivery_type',
        'last_number'
    ];

    protected $casts = [
        'last_number' => 'integer'
    ];

    /**
     * Relationship with City model
     */
    public function city()
    {
        return $this->belongsTo(\App\Models\City::class);
    }

    // Delivery type constants
    const DELIVERY_TYPE_DROP_POINT = 'drop_point';
    const DELIVERY_TYPE_UDROP = 'udrop';
    const DELIVERY_TYPE_ADDRESS = 'address';

    /**
     * Get next shipment code for city and delivery type
     */
    public static function getNextShipmentCode(string $cityName, string $deliveryType): string
    {
        // Try to find existing city in database first
        $city = \App\Models\City::where('name', $cityName)->first();
        $cityId = $city ? $city->id : null;

        $cityCode = self::where('city_name', $cityName)
            ->where('delivery_type', $deliveryType)
            ->first();

        if (!$cityCode) {
            // Create new city code entry if doesn't exist
            $codePrefix = self::generateCodePrefix($cityName, $deliveryType);
            $cityCode = self::create([
                'city_name' => $cityName,
                'city_id' => $cityId, // Can be null if city not in database
                'code_prefix' => $codePrefix,
                'delivery_type' => $deliveryType,
                'last_number' => 0
            ]);
        }

        // Increment and save
        $cityCode->increment('last_number');
        
        return $cityCode->code_prefix . str_pad($cityCode->last_number, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Generate code prefix based on city name and delivery type
     */
    private static function generateCodePrefix(string $cityName, string $deliveryType): string
    {
        // Get city prefix based on city name (using only English letters)
        $cityPrefix = match($cityName) {
            'Klaipėda' => 'Kl',
            'Kaunas' => 'K',
            'Vilnius' => 'V',
            'Šiauliai' => 'Sl',
            'Panevėžys' => 'P',
            'Alytus' => 'Al',
            'Marijampolė' => 'M',
            'Mazeikiai' => 'Mz',
            'Jonava' => 'Jo',
            'Utena' => 'Ut',
            default => self::generateEnglishPrefix($cityName)
        };
        
        // Get delivery type suffix
        $deliverySuffix = match($deliveryType) {
            self::DELIVERY_TYPE_DROP_POINT => 'd',
            self::DELIVERY_TYPE_UDROP => 'u',
            self::DELIVERY_TYPE_ADDRESS => 'n',
            default => 'n'
        };

        return $cityPrefix . $deliverySuffix;
    }

    /**
     * Generate English prefix from city name using slug method
     */
    private static function generateEnglishPrefix(string $cityName): string
    {
        // Use Laravel's slug method to convert Lithuanian characters to English
        $englishName = \Illuminate\Support\Str::slug($cityName, '');
        
        // Get first 2 characters and make them uppercase
        return strtoupper(substr($englishName, 0, 2));
    }
}
