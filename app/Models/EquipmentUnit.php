<?php

namespace App\Models;

use App\Enum\EquipmentUnitStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['equipment_id', 'asset_tag', 'serial_number', 'status', 'attributes', 'condition_notes'])]
class EquipmentUnit extends Model
{
    protected function casts(): array
    {
        return [
            'status' => EquipmentUnitStatus::class,
            'attributes' => 'array',
        ];
    }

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

    #[Scope]
    protected function searchByStatus(Builder $query, ?EquipmentUnitStatus $status): void
    {
        if ($status !== null) {
            $query->where('status', $status);
        }
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
