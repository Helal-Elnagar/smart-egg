<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasOtp;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Cart\Models\Cart;
use Modules\Cities\Models\City;
use Modules\Cities\Models\District;
use Modules\Cities\Models\Region;
use Modules\Order\Models\Order;
use Modules\User\Models\Address;
use Modules\Wallet\Models\Transaction;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasOtp, LogsLocalizedActivity, Notifiable, Searchable;

    protected $fillable = [
        'name',
        'email',
        'country_code',
        'phone',
        'password',
        'is_active',
        'type',
        'fcm_token',
        'balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name', 'email', 'phone'];

    protected $sortableColumns = ['id', 'name', 'email', 'phone', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
        ];
    }

    public function active()
    {
        return $this->is_active == true;
    }

    // The otp() method is now provided by the HasOtp trait as morphOne relationship

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function address()
    {
        return $this->hasMany(Address::class);
    }

    public function cart()
    {
        return $this->morphOne(Cart::class, 'user');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(DeviceToken::class, 'tokenable');
    }

    // Scope for delivery type users
    public function scopeDelivery($query)
    {
        return $query->where('type', 'delivery');
    }

    // Scope for client type users
    public function scopeClient($query)
    {
        return $query->where('type', 'client');
    }

    public function orders()
    {
        return $this->morphMany(Order::class, 'user');
    }
}
