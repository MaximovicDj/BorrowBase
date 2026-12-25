<?php

namespace App\Models;

use App\Concerns\GlobalSearches;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use GlobalSearches;

    protected $fillable = ['id', 'category_id', 'name', 'slug', 'description', 'image', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function equipmentUnits()
    {
        return $this->hasMany(EquipmentUnit::class);
    }
}
