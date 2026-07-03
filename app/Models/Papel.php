<?php

namespace App\Models;

use App\Models\Traits\FiltersByProjeto;

class Papel extends OrganizacaoModel
{
    use FiltersByProjeto;

    protected $table = 'papeis';

    protected $fillable = [
        'projeto_id',
        'descricao',
    ];
}
