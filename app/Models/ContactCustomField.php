<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactCustomField extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'business_id',
        'field_name',
        'field_label',
        'field_type',
        'options',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(ContactCustomFieldValue::class, 'custom_field_id');
    }
}
