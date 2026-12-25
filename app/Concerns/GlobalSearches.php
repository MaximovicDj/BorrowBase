<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use App\Enum\RoleEnum;

trait GlobalSearches
{
    #[Scope]
    protected function searchByName(Builder $query, ?string $name): void
    {
        $name = trim($name ?? '');

        if ($name !== '') {
            $query->whereLike($query->qualifyColumn('name'), "%{$name}%");
        }
    }

    #[Scope]
    protected function searchByStatus(Builder $query, ?string $status): void
    {
        if ($status !== '') {
            match ($status) {
                'active' => $query->where($query->qualifyColumn('status'), 1),
                'inactive' => $query->where($query->qualifyColumn('status'), 0),
                default => '',
            };
        }
    }

    #[Scope]
    protected function searchByCategory(Builder $query, ?int $category): void
    {
        if($category) {
            $query->where('category_id', $category);
        }
    }

    #[Scope]
    protected function searchByRole(Builder $query, ?string $role): void
    {
        if($role) {
            match ($role) {
                RoleEnum::Admin->value,
                RoleEnum::Member->value,
                RoleEnum::Staff->value => $query->whereHas(
                    'roles',
                    function (Builder $roleQuery) use ($role): void {
                        $roleQuery->where('name', $role);
                    },
                ),
                default => '',
            };
        }
    }
}
