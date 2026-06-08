<?php

namespace App\Models\Concerns;

use App\Models\Tenant;
use App\Services\CurrentTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model): void {
            if ($model->getAttribute('tenant_id') !== null) {
                return;
            }

            $tenant = app(CurrentTenant::class)->get();

            if ($tenant !== null) {
                $model->setAttribute('tenant_id', $tenant->id);
            }
        });
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function scopeForCurrentTenant(Builder $query): Builder
    {
        $tenant = app(CurrentTenant::class)->get();

        if ($tenant === null) {
            return $query;
        }

        return $query->where($query->qualifyColumn('tenant_id'), $tenant->id);
    }
}
