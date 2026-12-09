<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    public const COL_MODEL = 'model';
    public const COL_IMAGES = 'images';

    protected $fillable = [
        self::COL_MODEL,
        self::COL_IMAGES,
    ];
}
