<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/** @method array{name: string, status?: bool|int|string|null, role?: array<int, int|string>|null} validated() */
class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role' => ['nullable', 'array'],
            'role.*' => ['integer', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['prohibited'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
