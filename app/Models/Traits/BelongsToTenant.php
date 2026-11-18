<?php

namespace App\Models\Traits;

use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function ($model) {
            if (empty($model->business_id) && Auth::check() && Auth::user()->business_id) {
                $model->business_id = Auth::user()->business_id;
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Auth::check()) {
                $user = Auth::user();
                if ($user->isBusinessAdmin() && $user->business_id) {
                    $builder->where($builder->getModel()->getTable() . '.business_id', $user->business_id);
                }
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function scopeForBusiness(Builder $query, int $businessId): Builder
    {
        return $query->where($this->getTable() . '.business_id', $businessId);
    }
}
