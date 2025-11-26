<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projeto extends Model
{
    use HasFactory;

    protected $fillable = [
        'metodologia_id',
        'status_id',
        'nome',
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

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'projetos_users')
            ->withPivot('papel_id')
            ->withTimestamps();
    }
}
