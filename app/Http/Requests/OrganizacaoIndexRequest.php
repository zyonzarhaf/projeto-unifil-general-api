<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizacaoIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filter.id' => 'sometimes|string',
            'filter.nome' => 'sometimes|string',
            'filter.slug' => 'sometimes|string',
            'filter.email' => 'sometimes|string',
            'filter.cpf_cnpj' => 'sometimes|string',
            'sort' => [
                'sometimes',
                'string',
                'regex:/^-?(id|nome|slug|email)$/',
            ],
            'per_page' => 'sometimes|integer|min:1|max:10000',
            'page' => 'sometimes|integer|min:1',
        ];
    }
}
