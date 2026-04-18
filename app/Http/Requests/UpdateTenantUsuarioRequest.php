<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTenantUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario');

        return [
            'nome' => 'sometimes|required|string|max:255',
            'sobrenome' => 'sometimes|required|string|max:255',
            'usuario' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', Rule::unique('usuarios')->ignore($usuarioId)],
            'password' => 'sometimes|required|string|min:8|confirmed',
        ];
    }
}
