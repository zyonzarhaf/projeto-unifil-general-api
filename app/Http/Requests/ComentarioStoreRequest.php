<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComentarioStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tarefa_id' => ['required', 'exists:tarefas,id'],
            'projeto_id' => ['required', 'exists:projetos,id'],
            'parent_id' => ['nullable', 'exists:comentarios,id'],
            'conteudo' => ['required', 'string'],
        ];
    }
}
