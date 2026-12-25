<?php

namespace App\Http\Requests\EquipmentUnit;

use App\Concerns\HandlesEquipmentUnitAttributes;
use App\Enum\EquipmentUnitStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentUnitRequest extends FormRequest
{
    use HandlesEquipmentUnitAttributes;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('equipment_unit'));
    }

    public function rules(): array
    {
        $unit = $this->route('equipment_unit');

        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'asset_tag' => ['required', 'string', 'max:255', Rule::unique('equipment_units')->ignore($unit)],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('equipment_units')->ignore($unit)],
            'status' => ['required', Rule::enum(EquipmentUnitStatus::class)],
            'attributes' => ['nullable', 'array'],
            'condition_notes' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
