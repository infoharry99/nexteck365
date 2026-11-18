<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAnalysisLog extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'contact_id',
        'user_id',
        'action_type',
        'prompt',
        'raw_response',
        'status',
        'error_message',
        'tokens_prompt',
        'tokens_completion',
        'model',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
