<?php

namespace App\Models;

use App\Http\Requests\PapelStoreRequest;
use App\Http\Requests\PapelUpdateRequest;
use App\Models\Traits\FiltersByProjeto;
use App\Models\Traits\ReferenciavelPeloCanvas;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Papel extends OrganizacaoModel
{
    use FiltersByProjeto, ReferenciavelPeloCanvas;

    protected $table = 'papeis';

    protected $fillable = [
        'organizacao_id',
        'projeto_id',
        'descricao',
    ];

    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }

    public function createPapel(PapelStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updatePapel(PapelUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
