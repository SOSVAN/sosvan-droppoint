<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessOrderDraft extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_ABANDONED = 'abandoned';

    protected $fillable = [
        'draft_id',
        'user_id',
        'business_sender_id',
        'payload',
        'order_ids',
        'status',
        'last_event',
        'last_error',
        'user_agent',
        'submitted_at',
        'completed_at',
        'expires_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'order_ids' => 'array',
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function businessSender(): BelongsTo
    {
        return $this->belongsTo(BusinessSender::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED && !empty($this->order_ids);
    }
}
