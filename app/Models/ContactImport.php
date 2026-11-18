<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactImport extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'filename',
        'total_rows',
        'imported_rows',
        'duplicate_rows',
        'invalid_rows',
        'status',
        'summary',
        'created_by',
    ];

    protected $casts = [
        'summary' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
