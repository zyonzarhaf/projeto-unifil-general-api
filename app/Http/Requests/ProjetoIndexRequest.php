<?php

namespace App\Http\Requests;

use App\Rules\DateOrDateRange;
use Illuminate\Foundation\Http\FormRequest;

class ProjetoIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filter.id' => 'sometimes|string',
            'filter.titulo' => 'sometimes|string',
            'filter.data_inicio' => ['sometimes', new DateOrDateRange],
            'filter.data_fim' => ['sometimes', new DateOrDateRange],
            'filter.data_vencimento' => ['sometimes', new DateOrDateRange],
            'filter.metodologia' => 'sometimes|string',
            'filter.status' => 'sometimes|string',
            'sort' => [
                'sometimes',
                'string',
                'regex:/^-?(id|titulo|data_inicio|data_fim|metodologia|status)$/',
            ],
            'per_page' => 'sometimes|integer|min:1|max:10000',
            'page' => 'sometimes|integer|min:1',
        ];
    }
}
