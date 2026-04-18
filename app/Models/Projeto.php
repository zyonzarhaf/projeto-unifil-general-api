<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projeto extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'metodologia_id',
        'status_id',
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'data_vencimento',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'data_vencimento' => 'date',
    ];

    public function metodologia(): BelongsTo
    {
        return $this->belongsTo(Metodologia::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class);
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'projetos_usuarios', 'projeto_id', 'usuario_id')
            ->withTimestamps();
    }
}
