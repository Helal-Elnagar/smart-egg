<?php

namespace Modules\Admin\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Admin\Traits\HasDynamicPermissions;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasDynamicPermissions, HasFactory, HasRoles, LogsLocalizedActivity, Notifiable, Searchable;

    protected $fillable = [
        'name',
        'email',
        'country_code',
        'phone',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $guard_name = 'dashboard';

    protected $searchableFields = ['name', 'email', 'phone'];

    protected $sortableColumns = ['id', 'name', 'email', 'phone', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    public function isActive()
    {
        return $this->is_active == true;
    }

    public function deviceTokens(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(\App\Models\DeviceToken::class, 'tokenable');
    }
}
