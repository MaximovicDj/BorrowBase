<?php

namespace App\Http\Requests\EquipmentUnit;

use App\Concerns\HasPaginationRules;
use App\Enum\EquipmentUnitStatus;
use App\Models\EquipmentUnit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexEquipmentUnitRequest extends FormRequest
{
    use HasPaginationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', EquipmentUnit::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in(['all', ...array_column(EquipmentUnitStatus::cases(), 'value')])],
            ...$this->paginationRules(),
        ];
    }
}
