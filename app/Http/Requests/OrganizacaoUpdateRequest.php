<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganizacaoUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('organizacoes', 'slug')->ignore($this->route('organizacao')),
            ],
            'email' => ['nullable', 'email', 'max:100'],
            'cpf_cnpj' => ['nullable', 'string', 'max:18'],
        ];
    }
}
