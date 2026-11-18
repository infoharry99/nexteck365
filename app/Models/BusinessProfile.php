<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'business_type',
        'industry',
        'category',
        'description',
        'products_services',
        'target_audience',
        'ideal_customer_profile',
        'target_industries',
        'target_company_size',
        'target_countries',
        'target_locations',
    ];

    protected $casts = [
        'target_industries' => 'array',
        'target_company_size' => 'array',
        'target_countries' => 'array',
        'target_locations' => 'array',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
