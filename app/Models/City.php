<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\DropPoint;
use App\Models\Order;

class City extends Model
{
    use HasFactory;

    public const COL_NAME = 'name';

    protected $fillable = [
        self::COL_NAME,
        'order'
    ];

    public function dropPoints(): HasMany
    {
        return $this->hasMany(DropPoint::class, 'city');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'pickup_city_id');
    }
}
