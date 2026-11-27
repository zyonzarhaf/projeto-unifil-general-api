<?php

namespace App\Models;

use App\Http\Requests\MetodologiaStoreRequest;
use App\Http\Requests\MetodologiaUpdateRequest;
use App\Models\Traits\ReferenciavelPeloCanvas;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Metodologia extends OrganizacaoModel
{
    use ReferenciavelPeloCanvas;

    protected $table = 'metodologias';

    protected $fillable = [
        'organizacao_id',
        'descricao',
    ];

    public function projetos(): HasMany
    {
        return $this->hasMany(Projeto::class);
    }

    public function etapas(): HasMany
    {
        return $this->hasMany(Etapa::class);
    }

    public function createMetodologia(MetodologiaStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateMetodologia(MetodologiaUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
