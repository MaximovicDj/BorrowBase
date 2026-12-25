<?php

namespace App\Concerns\Search;

use App\Enum\RoleEnum;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByRole
{
    /** @param Builder<static> $query */
    #[Scope]
    protected function searchByRole(Builder $query, ?string $role): void
    {
        if ($role !== null && RoleEnum::tryFrom($role) !== null) {
            $query->whereHas('roles', function (Builder $roles) use ($role): void {
                $roles->where('name', $role);
            });
        }
    }
}
