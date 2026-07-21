<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasTenants
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole('admin')
            || $this->getAllPermissions()
                ->filter(fn ($permission) => ! str_starts_with($permission->name, 'domain:'))
                ->isNotEmpty();
    }

    public function getTenants(Panel $panel): Collection
    {
        return Domain::all()->filter(
            fn (Domain $domain) => $this->hasPermissionTo("domain:{$domain->slug}")
        );
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->hasPermissionTo("domain:{$tenant->slug}");
    }
}
