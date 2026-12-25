<?php

namespace App\Concerns\Search;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByName
{
    /** @param Builder<static> $query */
    #[Scope]
    protected function searchByName(Builder $query, ?string $name): void
    {
        $name = trim($name ?? '');

        if ($name !== '') {
            $query->whereLike($query->qualifyColumn('name'), "%{$name}%");
        }
    }
}
