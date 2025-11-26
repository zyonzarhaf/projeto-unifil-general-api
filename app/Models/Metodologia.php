<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Metodologia extends Model
{
    use HasFactory;

    protected $fillable = ['nome'];

    public function etapas(): HasMany
    {
        return $this->hasMany(Etapa::class);
    }

    public function projetos(): HasMany
    {
        return $this->hasMany(Projeto::class);
    }
}
