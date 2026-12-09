<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sender extends Model
{
    use HasFactory;

    public const COL_USER_ID = 'user_id';
    public const COL_BONUS = 'bonus';
    public const COL_UNREGISTERED = 'unregistered';

    protected $fillable = [
        self::COL_USER_ID,
        self::COL_BONUS,
        self::COL_UNREGISTERED
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function unregisteredSender(): BelongsTo
    {
        return $this->belongsTo(UnregisteredSender::class);
    }
}
