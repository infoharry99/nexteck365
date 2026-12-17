<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'business_id',
        'phone',
        'status',
        'first_login_completed',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'first_login_completed' => 'boolean',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBusinessAdmin(): bool
    {
        return $this->role === 'business_admin';
    }

    public function isBusinessViewer(): bool
    {
        return $this->role === 'business_viewer';
    }

    public function isTelecaller(): bool
    {
        return $this->role === 'telecaller';
    }

    public function hasBusinessAccess(): bool
    {
        return in_array($this->role, ['business_admin', 'business_viewer'], true);
    }

    public function callAssignments(): HasMany
    {
        return $this->hasMany(ContactCallAssignment::class, 'telecaller_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
