<?php

namespace App\Models;

use App\Models\Traits\FiltersByProjeto;

class Status extends OrganizacaoModel
{
    use FiltersByProjeto;

    protected $table = 'status';

    protected $fillable = [
        'projeto_id',
        'descricao',
    ];
}
