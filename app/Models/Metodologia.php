<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Metodologia extends TenantModel
{
    use HasFactory;

    protected $fillable = ['descricao'];

    public function etapas(): HasMany
    {
        return $this->hasMany(Etapa::class)->orderBy('ordem');
    }

    public function projetos(): HasMany
    {
        return $this->hasMany(Projeto::class);
    }
}
