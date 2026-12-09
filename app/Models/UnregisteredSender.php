<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UnregisteredSender extends Model
{
    use HasFactory;

    protected $table = 'unregistered_sender';

    public const COL_SENDER_ID = 'sender_id';
    public const COL_EMAIL = 'sender_email';
    public const COL_PHONE = 'sender_phone';
    public const COL_ORDER_ID = 'order_id';

    protected $fillable = [
        self::COL_SENDER_ID,
        self::COL_EMAIL,
        self::COL_PHONE,
        self::COL_ORDER_ID,
    ];

    public function sender(): HasOne
    {
        return $this->hasOne(Sender::class);
    }
}
