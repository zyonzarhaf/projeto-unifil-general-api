<?php

namespace App\Models;

use App\Models\Traits\FiltersByProjeto;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarefa extends OrganizacaoModel
{
    use FiltersByProjeto;

    protected $table = 'tarefas';

    protected $fillable = [
        'projeto_id',
        'etapa_id',
        'status_id',
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'prioridade',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
        ];
    }

    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    public function etapa(): BelongsTo
    {
        return $this->belongsTo(Etapa::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function createTarefa($request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateTarefa($request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
