<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaqItem extends Model
{
    use HasFactory;

    public const COL_FAQ_SECTION_ID = 'faq_section_id';
    public const COL_NAME = 'name';
    public const COL_DESCRIPTION = 'description';
    public const COL_STATUS = 'status';
    public const COL_POSITION = 'position';
    public const COL_IS_FEATURED = 'is_featured';

    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_DISABLED = 'DISABLED';

    protected $fillable = [
        self::COL_FAQ_SECTION_ID,
        self::COL_NAME,
        self::COL_DESCRIPTION,
        self::COL_STATUS,
        self::COL_POSITION,
        self::COL_IS_FEATURED,
    ];

    protected $casts = [
        self::COL_NAME => 'array',
        self::COL_DESCRIPTION => 'array',
        self::COL_POSITION => 'integer',
        self::COL_IS_FEATURED => 'boolean',
    ];

    public function faqSection(): BelongsTo
    {
        return $this->belongsTo(FaqSection::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    public function scopeBySection($query, $sectionId)
    {
        return $query->where('faq_section_id', $sectionId);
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

    public function getDescription($locale = 'lt')
    {
        // Jei description yra string, grąžink jį
        if (is_string($this->description)) {
            return $this->description;
        }
        
        // Jei description yra array/JSON
        if (is_array($this->description)) {
            return $this->description[$locale] ?? $this->description['lt'] ?? '';
        }
        
        return '';
    }

    public function getDescriptionLt()
    {
        return $this->getDescription('lt');
    }

    public function getDescriptionEn()
    {
        return $this->getDescription('en');
    }

    public function getDescriptionRu()
    {
        return $this->getDescription('ru');
    }

    public function setName($lt, $en = null, $ru = null)
    {
        $this->name = [
            'lt' => $lt,
            'en' => $en ?? $lt,
            'ru' => $ru ?? $lt,
        ];
    }

    public function setDescription($lt, $en = null, $ru = null)
    {
        $this->description = [
            'lt' => $lt,
            'en' => $en ?? $lt,
            'ru' => $ru ?? $lt,
        ];
    }
} 