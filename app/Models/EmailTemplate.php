<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'title',
        'subject',
        'body',
        'type',
    ];
}
