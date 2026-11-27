<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UsuarioUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->editaASiMesmo() || Gate::allows('usuarios.atualizar');
    }

    public function editaASiMesmo(): bool
    {
        return (int) $this->route('usuario') === $this->user()->id;
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario');
        $podeAtribuirOrganizacoes = Gate::allows('usuarios.atribuir-organizacoes');
        $papeisAtribuiveis = Gate::allows('usuarios.atribuir-papel-administrador')
            ? ['administrador', 'membro']
            : ['membro'];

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
        ] + match (true) {
            // Na auto-edição só os dados pessoais; vínculo e papel ficam com quem gerencia
            $this->editaASiMesmo() => [
                'organizacoes_papeis' => ['prohibited'],
                'papel' => ['prohibited'],
            ],
            /*
             * Super-administrador: organizacoes_papeis, array de objetos {organizacao_id, papel}
             * - N itens; substitui as organizações do usuário
             * - papel omitido mantém o papel atual (ou "membro" em organização nova)
             */
            $podeAtribuirOrganizacoes => [
                'papel' => ['prohibited'],
                'organizacoes_papeis' => ['sometimes', 'array', 'min:1'],
                'organizacoes_papeis.*.organizacao_id' => ['required', 'integer', 'distinct', 'exists:organizacoes,id'],
                'organizacoes_papeis.*.papel' => ['sometimes', 'string', Rule::in($papeisAtribuiveis)],
            ],
            // Administrador: só o papel na organização da sessão; omitido mantém o atual
            default => [
                'organizacoes_papeis' => ['prohibited'],
                'papel' => ['sometimes', 'string', Rule::in($papeisAtribuiveis)],
            ],
        };
    }

    public function messages(): array
    {
        if ($this->editaASiMesmo()) {
            return [
                'organizacoes_papeis.prohibited' => 'No próprio usuário só os dados pessoais podem ser alterados.',
                'papel.prohibited' => 'No próprio usuário só os dados pessoais podem ser alterados.',
            ];
        }

        return [
            'organizacoes_papeis.prohibited' => 'Administrador informa só o campo papel; a organização é a da sessão.',
            'papel.prohibited' => 'Super-administrador informa organizacoes_papeis: [{organizacao_id, papel}].',
        ];
    }
}
