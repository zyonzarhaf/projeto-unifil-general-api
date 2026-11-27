<?php

namespace App\Models;

use App\Http\Requests\EtapaStoreRequest;
use App\Http\Requests\EtapaUpdateRequest;
use App\Models\Traits\ReferenciavelPeloCanvas;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etapa extends OrganizacaoModel
{
    use ReferenciavelPeloCanvas;

    protected $table = 'etapas';

    protected $fillable = [
        'organizacao_id',
        'metodologia_id',
        'descricao',
        'ordem',
        'duracao',
    ];

    public function metodologia(): BelongsTo
    {
        return $this->belongsTo(Metodologia::class);
    }

    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class);
    }

    public function createEtapa(EtapaStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateEtapa(EtapaUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
