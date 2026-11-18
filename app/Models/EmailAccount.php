<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class EmailAccount extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'name',
        'provider',
        'sending_email',
        'sending_name',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'encryption',
        'sending_domain',
        'daily_limit',
        'hourly_limit',
        'sent_today',
        'sent_this_hour',
        'warmup_enabled',
        'warmup_day',
        'warmup_daily_limit',
        'spf_status',
        'dkim_status',
        'dmarc_status',
        'status',
        'last_error',
    ];

    protected $hidden = [
        'smtp_password',
    ];

    protected $casts = [
        'warmup_enabled' => 'boolean',
    ];

    public function setSmtpPasswordAttribute($value): void
    {
        $this->attributes['smtp_password'] = !empty($value) ? Crypt::encryptString($value) : null;
    }

    public function getDecryptedPassword(): ?string
    {
        if (empty($this->attributes['smtp_password'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['smtp_password']);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }
}
