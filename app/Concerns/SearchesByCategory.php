<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait SearchesByCategory
{
    #[Scope]
    protected function searchByCategory(Builder $query, ?int $category): void
    {
        if ($category !== null) {
            $query->where('category_id', $category);
        }
    }
}
