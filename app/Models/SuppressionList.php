<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuppressionList extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'suppression_list';

    protected $fillable = [
        'business_id',
        'email',
        'reason',
    ];
}
