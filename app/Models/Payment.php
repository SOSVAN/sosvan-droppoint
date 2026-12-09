<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public const COL_BUSINESS_SENDER_ID = 'business_sender_id';
    public const COL_SENDER_ID = 'sender_id';
    public const COL_PAYER_TYPE = 'payer_type';
    public const COL_ORDER_ID = 'order_id';
    public const COL_PAYMENT_REF = 'payment_ref';
    public const COL_PRICE = 'price';
    public const COL_RESPONSE = 'response';
    public const COL_ORDERS = 'orders';

    protected $fillable = [
        self::COL_BUSINESS_SENDER_ID,
        self::COL_SENDER_ID,
        self::COL_PAYER_TYPE,
        self::COL_ORDER_ID,
        self::COL_PAYMENT_REF,
        self::COL_PRICE,
        self::COL_RESPONSE,
        self::COL_ORDERS,
    ];
}
