<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Metodologia extends OrganizacaoModel
{
    protected $table = 'metodologias';

    protected $fillable = [
        'organizacao_id',
        'descricao',
        'canvas_state',
    ];

    protected function casts(): array
    {
        return [
            'canvas_state' => 'json',
        ];
    }

    public function projetos(): HasMany
    {
        return $this->hasMany(Projeto::class);
    }

    public function etapas(): HasMany
    {
        return $this->hasMany(Etapa::class);
    }
}
