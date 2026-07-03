<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EtapaIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filter.id' => 'sometimes|string',
            'filter.descricao' => 'sometimes|string',
            'filter.metodologia_id' => 'sometimes|integer',
            'filter.metodologia.descricao' => 'sometimes|string',
            'filter.ordem' => 'sometimes|integer',
            'filter.duracao' => 'sometimes|integer',
            'sort' => [
                'sometimes',
                'string',
                'regex:/^-?(id|descricao|ordem|duracao|metodologia_id|metodologia_descricao)$/',
            ],
            'per_page' => 'sometimes|integer|min:1|max:10000',
            'page' => 'sometimes|integer|min:1',
        ];
    }
}
