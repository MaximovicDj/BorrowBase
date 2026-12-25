<?php

namespace App\Http\Resources;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Equipment */
class EquipmentResource extends JsonResource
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
            'category' => new CategoryResource($this->whenLoaded('category')),
            'equipmentUnits' => EquipmentUnitResource::collection($this->whenLoaded('equipmentUnits')),
            'unitsCount' => $this->whenCounted('equipmentUnits'),
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image,
            'status' => $this->status,
            'created' => $this->created_at?->diffForHumans(),
            'modelName' => 'Equipment',
        ];
    }
}
