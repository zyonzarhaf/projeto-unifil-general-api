<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjetoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metodologia_id' => 'sometimes|required|exists:metodologias,id',
            'status_id' => 'sometimes|required|exists:status,id',
            'titulo' => 'sometimes|required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
        ];
    }
}
