<?php

namespace App\Concerns\Search;

use App\Enum\EquipmentUnitStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByUnitStatus
{
    /** @param Builder<static> $query */
    #[Scope]
    protected function searchByStatus(Builder $query, ?EquipmentUnitStatus $status): void
    {
        if ($status !== null) {
            $query->where('status', $status);
        }
    }
}
