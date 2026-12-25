<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    /**
     * @param  array{name: string, description?: string|null, status?: bool|int|string|null}  $attributes
     */
    public function create(array $attributes): Category
    {
        return Category::create($this->withSlug($attributes));
    }

    /**
     * @param  array{name: string, description?: string|null, status?: bool|int|string|null}  $attributes
     */
    public function update(Category $category, array $attributes): void
    {
        $category->update($this->withSlug($attributes));
    }

    public function delete(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $lockedCategory = Category::lockForUpdate()->findOrFail($category->id);
            if ($lockedCategory->equipments()->exists()) {
                throw ValidationException::withMessages([
                    'delete' => 'This category contains equipment. Move or delete the equipment before deleting the category.',
                ]);
            }

            $lockedCategory->delete();
        });
    }

    public function toggleStatus(Category $category): void
    {
        $category->update(['status' => ! $category->status]);
    }

    /**
     * @param  array{name: string, description?: string|null, status?: bool|int|string|null}  $attributes
     * @return array{name: string, slug: string, description?: string|null, status?: bool|int|string|null}
     */
    private function withSlug(array $attributes): array
    {
        $attributes['slug'] = Str::slug($attributes['name']);

        return $attributes;
    }
}
