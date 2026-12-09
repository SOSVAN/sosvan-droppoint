<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVerify extends Model
{
    use HasFactory;

    public $table = "users_verify";

    public const COL_USER_ID = 'user_id';
    public const COL_TOKEN = 'token';

    /**
     * Write code on Method
     *
     * @return response()
     */
    protected $fillable = [
        self::COL_USER_ID,
        self::COL_TOKEN,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
