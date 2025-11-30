<?php

namespace Modules\Supplier\App\Models;

use App\Traits\HasAutoMedia;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class Supplier extends Model implements HasMedia
{
    use HasAutoMedia, HasFactory, Searchable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'account_type',
        'product_types',
        'commercial_registration_number',
        'commercial_issue_date',
        'commercial_expiry_date',

        'tax_number',
        'municipality_license_number',
        'municipality_issue_date',
        'municipality_expiry_date',

        'region_id',
        'city_id',
        'map_location',
        'bank_name',
        'beneficiary_name',
        'account_number',
        'iban',
        'review_status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'product_types' => 'array',
            'commercial_issue_date' => 'date',
            'commercial_expiry_date' => 'date',
            'municipality_issue_date' => 'date',
            'municipality_expiry_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected array $searchableFields = ['name', 'email', 'phone', 'account_type', 'review_status'];

    protected array $sortableColumns = ['id', 'name', 'email', 'phone', 'account_type', 'review_status', 'is_active', 'created_at'];

    protected string $searchDateField = 'created_at';

    protected array $autoMedia = [
        'logo' => 'supplier_logo',
        'commercial_document' => 'supplier_commercial_document',
        'tax_certificate_image' => 'supplier_tax_certificate',
        'municipality_license_image' => 'supplier_municipality_license',
        'phone_ownership_image' => 'supplier_phone_ownership',
    ];
}
