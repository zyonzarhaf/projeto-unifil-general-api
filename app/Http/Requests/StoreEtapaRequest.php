<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEtapaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => 'required|string|max:255',
            'metodologia_id' => 'required|exists:metodologias,id',
            'duracao' => 'nullable|integer',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'ordem' => 'nullable|integer',
        ];
    }
}
