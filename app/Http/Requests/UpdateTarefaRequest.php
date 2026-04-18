<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTarefaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'projeto_id' => 'sometimes|required|exists:projetos,id',
            'status_id' => 'sometimes|required|exists:status,id',
            'user_id' => 'sometimes|required|exists:usuarios,id',
            'titulo' => 'sometimes|required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
            'etapa_id' => 'nullable|exists:etapas,id',
        ];
    }
}
