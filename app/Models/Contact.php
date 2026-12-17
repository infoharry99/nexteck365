<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'name',
        'company_name',
        'email',
        'phone',
        'website',
        'description',
        'industry',
        'company_size',
        'country',
        'state',
        'city',
        'linkedin_url',
        'social_media_url',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'job_title',
        'additional_info',
        'status',
        'is_personal_email',
    ];

    protected $casts = [
        'is_personal_email' => 'boolean',
    ];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(ContactTag::class, 'contact_tag_pivot', 'contact_id', 'tag_id');
    }

    public function customFieldValues(): HasMany
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }

    public function leadScores(): HasMany
    {
        return $this->hasMany(LeadScore::class)->latest();
    }

    public function latestLeadScore(): HasOne
    {
        return $this->hasOne(LeadScore::class)->where('is_latest', true);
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

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class)->latest();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function callAssignments(): HasMany
    {
        return $this->hasMany(ContactCallAssignment::class)->latest('assigned_date')->latest('id');
    }

    public function latestCallAssignment(): HasOne
    {
        return $this->hasOne(ContactCallAssignment::class)->latestOfMany();
    }
}
