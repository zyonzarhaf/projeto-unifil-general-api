<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

class Organizacao extends Model
{
    protected $table = 'organizacoes';

    protected $fillable = [
        'nome',
        'slug',
        'email',
        'cpf_cnpj',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'organizacoes_usuarios',
            'organizacao_id',
            'usuario_id'
        )->withTimestamps();
    }

    public function updateOrganizacao($request): self
    {
        $this->update($request->validated());
        Cache::forget("organizacao:{$this->id}");

        return $this;
    }
}
