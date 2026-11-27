<?php

namespace App\Models;

use App\Http\Requests\TarefaStoreRequest;
use App\Http\Requests\TarefaUpdateRequest;
use App\Models\Traits\FiltersByProjeto;
use App\Models\Traits\ReferenciavelPeloCanvas;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarefa extends OrganizacaoModel
{
    use FiltersByProjeto, ReferenciavelPeloCanvas;

    protected $table = 'tarefas';

    protected $fillable = [
        'organizacao_id',
        'projeto_id',
        'etapa_id',
        'status_id',
        'usuario_id',
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'prioridade',
        'horas_gastas',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
            'horas_gastas' => 'float',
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

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function createTarefa(TarefaStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateTarefa(TarefaUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
