<?php

namespace App\Concerns\Search;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByIdentifier
{
    /** @param Builder<static> $query */
    #[Scope]
    protected function searchByIdentifier(Builder $query, string $search): void
    {
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->whereLike('asset_tag', "%{$search}%")
                    ->orWhereLike('serial_number', "%{$search}%");
            });
        }
    }
}
