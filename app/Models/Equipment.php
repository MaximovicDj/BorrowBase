<?php

namespace App\Models;

use App\Concerns\Search\SearchesByCategory;
use App\Concerns\Search\SearchesByName;
use App\Concerns\Search\SearchesByStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'slug', 'description', 'image', 'status'])]
class Equipment extends Model
{
    use SearchesByCategory, SearchesByName, SearchesByStatus;

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<EquipmentUnit, $this> */
    public function equipmentUnits(): HasMany
    {
        return $this->hasMany(EquipmentUnit::class);
    }
}
