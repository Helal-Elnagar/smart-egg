<?php

namespace Modules\Address\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

// use Modules\Address\Database\Factories\AddressFactory;

class Address extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'receiver_name',
        'phone',
        'lat',
        'lang',
        'description',
        'is_default',
        'addressable_id',
        'addressable_type',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:8',
            'lang' => 'decimal:8',
            'is_default' => 'boolean',
        ];
    }

    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeOwnedBy($query, object $user)
    {
        return $query->where('addressable_type', get_class($user))
            ->where('addressable_id', (int) $user->getAuthIdentifier());
    }

    // protected static function newFactory(): AddressFactory
    // {
    //     // return AddressFactory::new();
    // }
}
