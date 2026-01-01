<?php

namespace Modules\Organiztion\App\Models;

use App\Traits\HasAutoMedia;
use App\Traits\HasOtp;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Address\Models\Address;
use Modules\Blog\Models\Comment;
use Modules\Blog\Models\Like;
use Modules\Order\Models\Order;
use Modules\Setting\Models\City;
use Modules\Setting\Models\Region;
use Spatie\MediaLibrary\HasMedia;

class Organization extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasAutoMedia, HasFactory, HasOtp, Notifiable, Searchable, SoftDeletes;

    protected $fillable = [
        'account_type',
        'full_name',
        'mobile_number',
        'email',
        'password',
        'establishment_name',
        'commercial_registration_number',
        'registration_issue_date',
        'registration_expiry_date',
        'tax_number',
        'legal_agent_name',
        'region_id',
        'city_id',
        'otp_verified',
        'account_status',
        'is_active',
        'lang',
        'is_notify',
    ];

    protected function casts(): array
    {
        return [
            'registration_issue_date' => 'date',
            'registration_expiry_date' => 'date',
            'otp_verified' => 'boolean',
            'is_active' => 'boolean',
            'is_notify' => 'boolean',
        ];
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected array $searchableFields = ['full_name', 'mobile_number', 'email', 'account_type', 'account_status'];

    protected array $sortableColumns = ['id', 'full_name', 'mobile_number', 'email', 'account_type', 'account_status', 'otp_verified', 'created_at'];

    protected string $searchDateField = 'created_at';

    protected array $autoMedia = [
        'establishment_logo' => 'organization_logo',
        'commercial_registration_image' => 'organization_commercial_document',
        'agency_document_image' => 'organization_agency_document',
        'profile' => 'profile',

    ];

    protected function getPhoneColumnName(): string
    {
        return 'mobile_number';
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Organization has many likes (polymorphic)
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function orders(): MorphMany
    {
        return $this->morphMany(Order::class, 'user');
    }

    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(\App\Models\DeviceToken::class, 'tokenable');
    }
}
