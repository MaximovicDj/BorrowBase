<?php

namespace App\Concerns;

trait HandlesEquipmentUnitAttributes
{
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['attributes.array' => 'Enter a valid JSON object, for example {"color": "Black"}.'];
    }
}
