<?php

namespace App\Concerns\Search;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByStatus
{
    #[Scope]
    protected function searchByStatus(Builder $query, ?string $status): void
    {
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where($query->qualifyColumn('status'), $status === 'active');
        }
    }
}
