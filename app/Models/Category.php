<?php

namespace App\Models;

use App\Concerns\GlobalSearches;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('name', 'slug', 'description', 'status')]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use GlobalSearches, HasFactory;

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }
}
