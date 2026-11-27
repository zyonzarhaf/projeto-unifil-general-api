<?php

namespace App\Models;

use App\Http\Requests\CanvasUpdateRequest;
use App\Http\Requests\MetodologiaStoreRequest;
use App\Http\Requests\MetodologiaUpdateRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Metodologia extends OrganizacaoModel
{
    protected $table = 'metodologias';

    protected $fillable = [
        'organizacao_id',
        'descricao',
        'canvas_state',
    ];

    protected function casts(): array
    {
        return [
            'canvas_state' => 'json',
        ];
    }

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

    public function updateCanvas(CanvasUpdateRequest $request): self
    {
        // input() em vez de validated(): validated() descarta os campos sem regra
        // (position, data, type...), que o front precisa de volta
        $this->canvas_state = $request->input('canvas_state');
        $this->save();

        return $this;
    }
}
