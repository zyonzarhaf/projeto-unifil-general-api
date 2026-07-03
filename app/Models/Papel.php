<?php

namespace App\Models;

use App\Models\Traits\FiltersByProjeto;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Papel extends OrganizacaoModel
{
    use FiltersByProjeto;

    protected $table = 'papeis';

    protected $fillable = [
        'organizacao_id',
        'projeto_id',
        'descricao',
    ];

    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }
}
