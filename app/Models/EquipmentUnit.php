<?php

namespace App\Models;

use App\Concerns\Search\SearchesByIdentifier;
use App\Concerns\Search\SearchesByUnitStatus;
use App\Enum\EquipmentUnitStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array<array-key, mixed>|null $attributes
 * @property list<array-key>|null $attribute_order
 */
#[Fillable(['equipment_id', 'asset_tag', 'serial_number', 'status', 'attributes', 'attribute_order', 'condition_notes'])]
class EquipmentUnit extends Model
{
    use SearchesByIdentifier, SearchesByUnitStatus;

    protected function casts(): array
    {
        return [
            'status' => EquipmentUnitStatus::class,
            'attributes' => 'array',
            'attribute_order' => 'array',
        ];
    }

    /** @return BelongsTo<Equipment, $this> */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
