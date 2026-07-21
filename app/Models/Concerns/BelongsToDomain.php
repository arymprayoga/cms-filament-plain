<?php

namespace App\Models\Concerns;

use App\Models\Domain;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToDomain
{
    protected static function bootBelongsToDomain(): void
    {
        static::addGlobalScope('domain', function (Builder $builder) {
            $domain = request()->attributes->get('current_domain');

            if ($domain) {
                $builder->where($builder->getModel()->getTable().'.domain_slug', $domain->slug);
            } elseif (app()->runningInConsole() && ! app()->runningUnitTests()) {
                // CLI context: no automatic scoping, allow manual domain_slug filtering
            } elseif (filament()->getCurrentPanel()?->hasTenancy()) {
                $tenant = filament()->getTenant();
                if ($tenant) {
                    $builder->where($builder->getModel()->getTable().'.domain_slug', $tenant->slug);
                }
            } else {
                $builder->whereRaw('1 = 0');
            }
        });

        static::creating(function (Model $model) {
            if (! $model->domain_slug && $domain = request()->attributes->get('current_domain')) {
                $model->domain_slug = $domain->slug;
            } elseif (! $model->domain_slug && filament()->getCurrentPanel()?->hasTenancy()) {
                $tenant = filament()->getTenant();
                if ($tenant) {
                    $model->domain_slug = $tenant->slug;
                }
            }
        });
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class, 'domain_slug', 'slug');
    }

    public static function withoutDomainScope()
    {
        return static::withoutGlobalScope('domain');
    }
}
