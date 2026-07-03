<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StatusStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'projeto_id' => ['required', 'exists:projetos,id'],
            'descricao' => ['required', 'string', 'max:100'],
        ];
    }
}
