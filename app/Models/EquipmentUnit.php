<?php

namespace App\Models;

use App\Concerns\Search\SearchesByIdentifier;
use App\Concerns\Search\SearchesByUnitStatus;
use App\Enum\EquipmentUnitStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['equipment_id', 'asset_tag', 'serial_number', 'status', 'attributes', 'condition_notes'])]
class EquipmentUnit extends Model
{
    use SearchesByIdentifier, SearchesByUnitStatus;

    protected function casts(): array
    {
        return [
            'status' => EquipmentUnitStatus::class,
            'attributes' => 'array',
        ];
    }

    /** @return BelongsTo<Equipment, $this> */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
