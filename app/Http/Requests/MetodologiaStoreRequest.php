<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MetodologiaStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:100'],
        ];
    }
}
