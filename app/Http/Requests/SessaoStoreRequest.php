<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SessaoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organizacao_id' => ['nullable', 'integer', 'required_without:projeto_id'],
            'projeto_id' => ['nullable', 'integer', 'required_without:organizacao_id'],
        ];
    }
}
