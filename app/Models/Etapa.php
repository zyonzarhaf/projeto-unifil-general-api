<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etapa extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'descricao',
        'metodologia_id',
        'duracao',
        'data_inicio',
        'data_fim',
        'ordem',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function metodologia(): BelongsTo
    {
        return $this->belongsTo(Metodologia::class);
    }

    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class);
    }
}
