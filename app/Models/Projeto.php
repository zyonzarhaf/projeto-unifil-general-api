<?php

namespace App\Models;

use App\Http\Requests\ProjetoStoreRequest;
use App\Http\Requests\ProjetoUpdateRequest;
use App\Models\Traits\ReferenciavelPeloCanvas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projeto extends OrganizacaoModel
{
    use ReferenciavelPeloCanvas;

    protected $table = 'projetos';

    protected $fillable = [
        'organizacao_id',
        'metodologia_id',
        'status_id',
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'data_vencimento',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
            'data_vencimento' => 'date',
            'canvas_state' => 'json',
        ];
    }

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

    // Etapas não pertencem ao projeto: são as da metodologia dele
    public function etapas(): HasMany
    {
        return $this->hasMany(Etapa::class, 'metodologia_id', 'metodologia_id');
    }

    public function canvasVinculos(): HasMany
    {
        return $this->hasMany(CanvasVinculo::class);
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'projetos_usuarios', 'projeto_id', 'usuario_id')
            ->withTimestamps();
    }

    public function scopeForSelectedProjeto(Builder $builder): void
    {
        $projetoId = static::getSelectedProjetoId();

        if ($projetoId) {
            $builder->where($this->getTable().'.id', $projetoId);
        }
    }

    public function createProjeto(ProjetoStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateProjeto(ProjetoUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
