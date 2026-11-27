<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Entidade vinculada a um nó do canvas de um projeto (derivada de projetos.canvas_state)
 */
class CanvasVinculo extends Model
{
    protected $table = 'canvas_vinculos';

    public $timestamps = false;

    protected $fillable = [
        'projeto_id',
        'entity_type',
        'entity_id',
    ];

    public function projeto(): BelongsTo
    {
        return $this->belongsTo(Projeto::class);
    }
}
