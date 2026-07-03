<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UsuarioStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('usuarios.create');
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'sobrenome' => ['required', 'string', 'max:255'],
            'usuario' => ['required', 'string', 'max:255', 'unique:usuarios,usuario'],
            'email' => ['required', 'email', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'organizacao_ids' => [
                Gate::allows('usuarios.assign-organizacoes')
                    ? 'required'
                    : 'prohibited',
                'array',
                'min:1',
            ],
            'organizacao_ids.*' => ['integer', 'exists:organizacoes,id'],
            'role' => [
                'sometimes',
                'string',
                Rule::in(
                    Gate::allows('usuarios.assign-role-admin')
                        ? ['admin', 'membro']
                        : ['membro']
                ),
            ],
        ];
    }
}
