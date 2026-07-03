<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioIndexRequest extends FormRequest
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
            'filter.sobrenome' => 'sometimes|string',
            'filter.email' => 'sometimes|string',
            'sort' => [
                'sometimes',
                'string',
                'regex:/^-?(id|nome|sobrenome|email)$/',
            ],
            'per_page' => 'sometimes|integer|min:1|max:10000',
            'page' => 'sometimes|integer|min:1',
        ];
    }
}
