<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Organizacao extends Model
{
    protected $table = 'organizacoes';

    protected $fillable = [
        'nome',
        'slug',
        'email',
        'cpf_cnpj',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'organizacoes_usuarios',
            'organizacao_id',
            'usuario_id'
        )->withTimestamps();
    }

    /** Tabelas de domínio com organizacao_id (chave estrangeira com RESTRICT) */
    private const TABELAS_DE_DOMINIO = [
        'projetos', 'etapas', 'tarefas', 'comentarios', 'status', 'metodologias', 'papeis',
    ];

    public function createOrganizacao($request): self
    {
        $this->fill($request->validated());
        $this->save();

        return $this;
    }

    public function updateOrganizacao($request): self
    {
        $this->update($request->validated());
        Cache::forget("organizacao:{$this->id}");

        return $this;
    }

    public function temVinculos(): bool
    {
        if ($this->users()->exists()) {
            return true;
        }

        foreach (self::TABELAS_DE_DOMINIO as $tabela) {
            if (DB::table($tabela)->where('organizacao_id', $this->id)->exists()) {
                return true;
            }
        }

        return false;
    }

    public function deleteOrganizacao(): void
    {
        $this->delete();
        Cache::forget("organizacao:{$this->id}");
    }
}
