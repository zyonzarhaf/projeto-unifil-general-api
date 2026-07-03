<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TarefaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'projeto_id' => ['required', 'exists:projetos,id'],
            'etapa_id' => ['nullable', 'exists:etapas,id'],
            'status_id' => ['nullable', 'exists:status,id'],
            'usuario_id' => ['nullable', 'exists:usuarios,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'data_inicio' => ['nullable', 'date_format:Y-m-d'],
            'data_fim' => ['nullable', 'date_format:Y-m-d'],
            'prioridade' => ['nullable', 'string', 'max:50'],
        ];
    }
}
