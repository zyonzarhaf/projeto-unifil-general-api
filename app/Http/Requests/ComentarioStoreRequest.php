<?php

namespace App\Http\Requests;

use App\Models\Tarefa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComentarioStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Comentário raiz informa a tarefa; resposta informa o pai e herda a tarefa dele
            'tarefa_id' => [
                'required_without:parent_id',
                'prohibits:parent_id',
                Rule::exists('tarefas', 'id')
                    ->where('organizacao_id', app('current_organizacao_id'))
                    ->where('projeto_id', Tarefa::getSelectedProjetoId()),
            ],
            // O projeto do pai é o da tarefa dele (comentarios.projeto_id pode estar nulo)
            'parent_id' => [
                'nullable',
                Rule::exists('comentarios', 'id')
                    ->where('organizacao_id', app('current_organizacao_id'))
                    ->whereIn('tarefa_id', Tarefa::query()
                        ->where('projeto_id', Tarefa::getSelectedProjetoId())
                        ->select('id')),
            ],
            'conteudo' => ['required', 'string'],
        ];
    }
}
