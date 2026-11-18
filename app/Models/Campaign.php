<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'email_account_id',
        'name',
        'description',
        'objective',
        'min_lead_score',
        'max_lead_score',
        'target_industries',
        'target_countries',
        'target_tags',
        'lead_categories',
        'scheduled_at',
        'timezone',
        'status',
    ];

    protected $casts = [
        'target_industries' => 'array',
        'target_countries' => 'array',
        'target_tags' => 'array',
        'lead_categories' => 'array',
        'scheduled_at' => 'datetime',
    ];

    public function emailAccount(): BelongsTo
    {
        return $this->belongsTo(EmailAccount::class);
    }

    public function sequenceSteps(): HasMany
    {
        return $this->hasMany(EmailSequenceStep::class)->orderBy('step_number');
    }

    public function campaignContacts(): HasMany
    {
        return $this->hasMany(CampaignContact::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function emailReplies(): HasMany
    {
        return $this->hasMany(EmailReply::class);
    }
}
