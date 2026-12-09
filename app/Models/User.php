<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use NotificationChannels\WebPush\HasPushSubscriptions;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Filament\Panel;

class User extends Authenticatable implements JWTSubject, MustVerifyEmail, FilamentUser
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes, HasPushSubscriptions;

    public $model_name = 'user';

    public const COL_NAME = 'name';
    public const COL_SURNAME = 'surname';
    public const COL_EMAIl = 'email';
    public const COL_PHONE = 'phone';
    public const COL_PASSWORD = 'password';
    public const COL_IS_EMAIL_VERIFIED = 'is_email_verified';
    public const COL_EXPIRE_AT = 'expire_at';
    public const COL_BANNED = 'banned';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        self::COL_NAME,
        self::COL_SURNAME,
        self::COL_EMAIl,
        self::COL_PHONE,
        self::COL_PASSWORD,
        self::COL_IS_EMAIL_VERIFIED,
        self::COL_EXPIRE_AT,
        self::COL_BANNED,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    public function sender(): HasOne
    {
        return $this->hasOne(Sender::class);
    }

    public function businessSender(): HasOne
    {
        return $this->hasOne(BusinessSender::class);
    }

    public function dropPoint(): HasOne
    {
        return $this->hasOne(DropPoint::class);
    }

    public function file(): MorphOne
    {
        return $this->morphOne(File::class, 'model');
    }

    public function isSubscriptionExpired(): bool
    {
        if(!is_null($this->expire_at)) {
            return (Carbon::now() > $this->expire_at ? true : false);
        } else {
            return true;
        }
    }

    /**
     * @return bool
     */
    public function isBanned(): bool
    {
        return $this->banned === true;
    }

    /**
     * Determine if the user can access the Filament admin panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->email === 'sosvanltd@gmail.com';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            // Rename email before deletion to avoid conflicts
            $originalEmail = $user->email;
            $newEmail = $originalEmail . '_deleted_at_' . Str::random(4);
            
            $user->email = $newEmail;
            $user->save();
        });
    }

}