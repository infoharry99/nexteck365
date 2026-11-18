<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadScore extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'contact_id',
        'score',
        'category',
        'industry_match',
        'service_relevance',
        'target_audience_match',
        'company_size_match',
        'business_compatibility',
        'summary',
        'opportunities',
        'reasons',
        'recommendation',
        'missing_information',
        'confidence',
        'tokens_used',
        'cost_estimate',
        'is_latest',
    ];

    protected $casts = [
        'opportunities' => 'array',
        'reasons' => 'array',
        'missing_information' => 'array',
        'is_latest' => 'boolean',
        'cost_estimate' => 'decimal:4',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
