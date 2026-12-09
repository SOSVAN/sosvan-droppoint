<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqSection extends Model
{
    use HasFactory;

    public const COL_NAME = 'name';
    public const COL_STATUS = 'status';
    public const COL_POSITION = 'position';

    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_DISABLED = 'DISABLED';

    protected $fillable = [
        self::COL_NAME,
        self::COL_STATUS,
        self::COL_POSITION,
    ];

    protected $casts = [
        self::COL_NAME => 'array',
        self::COL_POSITION => 'integer',
    ];

    public function faqItems(): HasMany
    {
        return $this->hasMany(FaqItem::class)->orderBy('position');
    }

    public function activeFaqItems(): HasMany
    {
        return $this->faqItems()->where('status', 'ACTIVE');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    public function getName($locale = 'lt')
    {
        // Jei name yra string, grąžink jį
        if (is_string($this->name)) {
            return $this->name;
        }
        
        // Jei name yra array/JSON
        if (is_array($this->name)) {
            return $this->name[$locale] ?? $this->name['lt'] ?? '';
        }
        
        return '';
    }

    public function getNameLt()
    {
        return $this->getName('lt');
    }

    public function getNameEn()
    {
        return $this->getName('en');
    }

    public function getNameRu()
    {
        return $this->getName('ru');
    }

    public function setName($lt, $en = null, $ru = null)
    {
        $this->name = [
            'lt' => $lt,
            'en' => $en ?? $lt,
            'ru' => $ru ?? $lt,
        ];
    }
} 