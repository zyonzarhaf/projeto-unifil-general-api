<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UsuarioUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('usuarios.update');
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario');

        return [
            'nome' => ['sometimes', 'required', 'string', 'max:255'],
            'sobrenome' => ['sometimes', 'required', 'string', 'max:255'],
            'usuario' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('usuarios', 'usuario')->ignore($usuarioId),
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('usuarios', 'email')->ignore($usuarioId),
            ],
            'password' => ['sometimes', 'required', 'string', 'min:8', 'confirmed'],
            'organizacao_ids' => [
                Gate::allows('usuarios.assign-organizacoes')
                    ? 'sometimes'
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
