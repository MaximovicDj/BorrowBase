<?php

namespace App\Concerns;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

trait HasPaginationRules
{
    /**
     * @return array{page: list<string>, perPage: list<string|In>}
     */
    protected function paginationRules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'perPage' => ['sometimes', 'integer', Rule::in(config('pagination.options'))],
        ];
    }

    public function perPage(): int
    {
        return $this->integer('perPage', config('pagination.default'));
    }
}
