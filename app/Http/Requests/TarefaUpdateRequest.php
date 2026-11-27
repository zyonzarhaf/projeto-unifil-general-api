<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TarefaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'etapa_id' => ['nullable', 'exists:etapas,id'],
            'status_id' => ['required', 'exists:status,id'],
            'usuario_id' => ['nullable', 'exists:usuarios,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'data_inicio' => ['nullable', 'date_format:Y-m-d'],
            // Sem data de início não há com o que comparar o fim
            'data_fim' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($this->filled('data_inicio'), 'after_or_equal:data_inicio'),
            ],
            'prioridade' => ['nullable', 'string', 'max:50'],
            // Horas com fração (1.5 = 1h30)
            'horas_gastas' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
        ];
    }
}
