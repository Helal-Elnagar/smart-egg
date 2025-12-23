<?php

namespace Modules\Setting\Models;

use App\Models\User;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\Setting\Database\Factories\ContactUsFactory;

class ContactUs extends Model
{
    use HasFactory, Searchable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'message',
        'message_type',
        'message_address',
        'city_id',
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name', 'email', 'phone', 'message', 'user_id'];

    protected $sortableColumns = ['id', 'name', 'email', 'phone', 'created_at'];

    protected $searchDateField = 'created_at';

    // protected static function newFactory(): ContactUsFactory
    // {
    //     // return ContactUsFactory::new();
    // }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
