<?php

namespace App\Models;

use App\Http\Requests\ComentarioStoreRequest;
use App\Http\Requests\ComentarioUpdateRequest;
use App\Models\Traits\FiltersByProjeto;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comentario extends OrganizacaoModel
{
    use FiltersByProjeto, SoftDeletes;

    protected $table = 'comentarios';

    protected $fillable = [
        'organizacao_id',
        'tarefa_id',
        'user_id',
        'projeto_id',
        'parent_id',
        'conteudo',
    ];

    public function tarefa(): BelongsTo
    {
        return $this->belongsTo(Tarefa::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function createComentario(ComentarioStoreRequest $request): self
    {
        $this->fill($request->validated());
        $this->user_id = $request->user()->id;
        if ($this->parent_id) {
            $this->tarefa_id = self::withTrashed()->findOrFail($this->parent_id)->tarefa_id;
        }

        $this->projeto_id = Tarefa::findOrFail($this->tarefa_id)->projeto_id;
        $this->save();

        return $this;
    }

    public function updateComentario(ComentarioUpdateRequest $request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }
}
