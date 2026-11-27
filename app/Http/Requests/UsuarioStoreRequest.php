<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UsuarioStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('usuarios.criar');
    }

    public function rules(): array
    {
        $podeAtribuirOrganizacoes = Gate::allows('usuarios.atribuir-organizacoes');
        $papeisAtribuiveis = Gate::allows('usuarios.atribuir-papel-administrador')
            ? ['administrador', 'membro']
            : ['membro'];

        return [
            'nome' => ['required', 'string', 'max:255'],
            'sobrenome' => ['required', 'string', 'max:255'],
            'usuario' => ['required', 'string', 'max:255', 'unique:usuarios,usuario'],
            'email' => ['required', 'email', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ] + ($podeAtribuirOrganizacoes ? [
            /*
             * Super-administrador: organizacoes_papeis, array de objetos {organizacao_id, papel}
             * - N itens, qualquer organização
             * - papel omitido vira "membro"
             */
            'papel' => ['prohibited'],
            'organizacoes_papeis' => ['required', 'array', 'min:1'],
            'organizacoes_papeis.*.organizacao_id' => ['required', 'integer', 'distinct', 'exists:organizacoes,id'],
            'organizacoes_papeis.*.papel' => ['sometimes', 'string', Rule::in($papeisAtribuiveis)],
        ] : [
            // Administrador: só o papel; a organização é a da sessão. Omitido vira "membro"
            'organizacoes_papeis' => ['prohibited'],
            'papel' => ['sometimes', 'string', Rule::in($papeisAtribuiveis)],
        ]);
    }

    public function messages(): array
    {
        return [
            'organizacoes_papeis.prohibited' => 'Administrador informa só o campo papel; a organização é a da sessão.',
            'papel.prohibited' => 'Super-administrador informa organizacoes_papeis: [{organizacao_id, papel}].',
        ];
    }
}
