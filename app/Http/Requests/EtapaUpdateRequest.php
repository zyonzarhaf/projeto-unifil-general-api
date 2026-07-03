<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EtapaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metodologia_id' => ['required', 'exists:metodologias,id'],
            'descricao' => ['required', 'string', 'max:255'],
            'ordem' => ['nullable', 'integer'],
            'duracao' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
