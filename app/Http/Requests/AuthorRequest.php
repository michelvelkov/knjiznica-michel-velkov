<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => ['bail', 'nullable', 'email', 'max:255', Rule::unique('authors', 'email')->ignore($this->route('author'))],
            'birth_year' => ['nullable', 'integer', 'between:1000,'.now()->year],
            'bio' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['email.unique' => 'Ta e-naslov je že vpisan pri drugem avtorju.'];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'ime',
            'last_name' => 'priimek',
            'email' => 'e-naslov',
            'birth_year' => 'letnica rojstva',
            'bio' => 'življenjepis',
            'is_active' => 'aktiven v katalogu',
        ];
    }
}
