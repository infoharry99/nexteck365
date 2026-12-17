<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactCallAssignment extends Model
{
    use HasFactory, BelongsToTenant;

    public const STATUSES = [
        'pending' => 'Pending',
        'connected' => 'Connected',
        'interested' => 'Interested',
        'callback' => 'Callback / Follow Up',
        'not_interested' => 'Not Interested',
        'no_answer' => 'No Answer',
        'busy' => 'Busy',
        'wrong_number' => 'Wrong Number',
    ];

    protected $fillable = [
        'business_id',
        'contact_id',
        'telecaller_id',
        'assigned_by',
        'assigned_date',
        'call_status',
        'remark',
        'called_at',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'called_at' => 'datetime',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function telecaller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'telecaller_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->call_status] ?? ucfirst(str_replace('_', ' ', $this->call_status));
    }

    public function statusBadgeClass(): string
    {
        return match ($this->call_status) {
            'interested' => 'bg-success-subtle text-success border-success-subtle',
            'connected' => 'bg-primary-subtle text-primary border-primary-subtle',
            'callback' => 'bg-warning-subtle text-warning border-warning-subtle',
            'not_interested', 'wrong_number' => 'bg-danger-subtle text-danger border-danger-subtle',
            'no_answer', 'busy' => 'bg-info-subtle text-info border-info-subtle',
            default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
        };
    }
}
