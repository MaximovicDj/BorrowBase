<?php

namespace App\Http\Resources;

use App\Models\EquipmentUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin EquipmentUnit */
class EquipmentUnitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'equipment_id' => $this->equipment_id,
            'equipment_name' => $this->whenLoaded('equipment', fn (): string => $this->equipment->name),
            'asset_tag' => $this->asset_tag,
            'serial_number' => $this->serial_number,
            'status' => $this->status,
            'attributes' => $this->attributes,
            'condition_notes' => $this->condition_notes,
        ];
    }
}
