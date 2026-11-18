<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SocialPost extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'user_id',
        'title',
        'caption',
        'media_type',
        'media_url',
        'scheduled_date',
        'platforms',
        'status',
        'is_instagram_posted',
        'instagram_posted_at',
        'is_facebook_posted',
        'facebook_posted_at',
        'is_linkedin_posted',
        'linkedin_posted_at',
        'is_tiktok_posted',
        'tiktok_posted_at',
        'ai_generated',
        'hashtags',
    ];

    protected $casts = [
        'platforms' => 'array',
        'scheduled_date' => 'date',
        'is_instagram_posted' => 'boolean',
        'is_facebook_posted' => 'boolean',
        'is_linkedin_posted' => 'boolean',
        'is_tiktok_posted' => 'boolean',
        'instagram_posted_at' => 'datetime',
        'facebook_posted_at' => 'datetime',
        'linkedin_posted_at' => 'datetime',
        'tiktok_posted_at' => 'datetime',
        'ai_generated' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPlatformSelected(string $platform): bool
    {
        $platforms = $this->platforms ?? [];
        return in_array(strtolower($platform), array_map('strtolower', $platforms));
    }

    public function isPlatformPosted(string $platform): bool
    {
        return match (strtolower($platform)) {
            'instagram' => (bool) $this->is_instagram_posted,
            'facebook' => (bool) $this->is_facebook_posted,
            'linkedin' => (bool) $this->is_linkedin_posted,
            'tiktok' => (bool) $this->is_tiktok_posted,
            default => false,
        };
    }

    public function getSelectedPlatforms(): array
    {
        return $this->platforms ?? ['instagram', 'facebook', 'linkedin', 'tiktok'];
    }

    public function completedPlatformCount(): int
    {
        $count = 0;
        foreach ($this->getSelectedPlatforms() as $platform) {
            if ($this->isPlatformPosted($platform)) {
                $count++;
            }
        }
        return $count;
    }

    public function allPlatformsDone(): bool
    {
        $selected = $this->getSelectedPlatforms();
        if (empty($selected)) {
            return false;
        }

        foreach ($selected as $platform) {
            if (!$this->isPlatformPosted($platform)) {
                return false;
            }
        }
        return true;
    }
}
