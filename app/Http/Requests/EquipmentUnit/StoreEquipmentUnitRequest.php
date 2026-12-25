<?php

namespace App\Http\Requests\EquipmentUnit;

use App\Enum\EquipmentUnitStatus;
use App\Models\EquipmentUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEquipmentUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', EquipmentUnit::class);
    }

    protected function prepareForValidation(): void
    {
        $attributes = $this->input('attributes');

        if (is_string($attributes) && str_starts_with(trim($attributes), '{')) {
            $decoded = json_decode($attributes, true);
            if (is_array($decoded)) {
                $this->merge(['attributes' => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'asset_tag' => ['required', 'string', 'max:255', Rule::unique('equipment_units')],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('equipment_units')],
            'status' => ['required', Rule::enum(EquipmentUnitStatus::class)],
            'attributes' => ['nullable', 'array'],
            'condition_notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return ['attributes.array' => 'Enter a valid JSON object, for example {"color": "Black"}.'];
    }
}
