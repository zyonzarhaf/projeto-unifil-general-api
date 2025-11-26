<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etapa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'metodologia_id',
        'duracao',
        'data_inicio',
        'data_fim',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function metodologia(): BelongsTo
    {
        return $this->belongsTo(Metodologia::class);
    }
}
