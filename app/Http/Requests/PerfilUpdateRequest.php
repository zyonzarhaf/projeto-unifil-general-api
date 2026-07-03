<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerfilUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'nome' => ['sometimes', 'required', 'string', 'max:255'],
            'sobrenome' => ['sometimes', 'required', 'string', 'max:255'],
            'usuario' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('usuarios', 'usuario')->ignore($userId),
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('usuarios', 'email')->ignore($userId),
            ],
            'password' => ['sometimes', 'required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
