<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PapelIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sort' => [
                'sometimes',
                'string',
                'regex:/^-?(id|descricao)$/',
            ],
        ];
    }
}
