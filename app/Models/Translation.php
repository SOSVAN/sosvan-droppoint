<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    protected $table = 'ltm_translations';

    protected $fillable = [
        'status',
        'locale',
        'group',
        'key',
        'value',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function scopeByLocale($query, $locale)
    {
        return $query->where('locale', $locale);
    }

    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('key', $key);
    }
} 