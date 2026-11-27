<?php

namespace App\Services\Canvas;

use App\Http\Requests\EtapaStoreRequest;
use App\Http\Requests\EtapaUpdateRequest;
use App\Http\Requests\MetodologiaStoreRequest;
use App\Http\Requests\MetodologiaUpdateRequest;
use App\Http\Requests\PapelStoreRequest;
use App\Http\Requests\PapelUpdateRequest;
use App\Http\Requests\ProjetoStoreRequest;
use App\Http\Requests\ProjetoUpdateRequest;
use App\Http\Requests\StatusStoreRequest;
use App\Http\Requests\StatusUpdateRequest;
use App\Http\Requests\TarefaStoreRequest;
use App\Http\Requests\TarefaUpdateRequest;
use App\Http\Requests\UsuarioStoreRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Models\Etapa;
use App\Models\Metodologia;
use App\Models\Papel;
use App\Models\Projeto;
use App\Models\Status;
use App\Models\Tarefa;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Entidades que um nó do canvas pode referenciar e criar/atualizar.
 * Escopo, permissões e requests são os mesmos dos controllers de cada entidade
 */
final class EntidadesDoCanvas
{
    /** @var array<string, class-string<Model>> */
    public const MODELS = [
        'projeto' => Projeto::class,
        'metodologia' => Metodologia::class,
        'etapa' => Etapa::class,
        'tarefa' => Tarefa::class,
        'status' => Status::class,
        'papel' => Papel::class,
        'usuario' => Usuario::class,
    ];

    /** Prefixo das permissões ({prefixo}.criar, {prefixo}.atualizar) */
    private const PERMISSOES = [
        'projeto' => 'projetos',
        'metodologia' => 'metodologias',
        'etapa' => 'etapas',
        'tarefa' => 'tarefas',
        'status' => 'status',
        'papel' => 'papeis',
        'usuario' => 'usuarios',
    ];

    /** @var array<string, array{criar: class-string, atualizar: class-string}> */
    private const REQUESTS = [
        'projeto' => ['criar' => ProjetoStoreRequest::class, 'atualizar' => ProjetoUpdateRequest::class],
        'metodologia' => ['criar' => MetodologiaStoreRequest::class, 'atualizar' => MetodologiaUpdateRequest::class],
        'etapa' => ['criar' => EtapaStoreRequest::class, 'atualizar' => EtapaUpdateRequest::class],
        'tarefa' => ['criar' => TarefaStoreRequest::class, 'atualizar' => TarefaUpdateRequest::class],
        'status' => ['criar' => StatusStoreRequest::class, 'atualizar' => StatusUpdateRequest::class],
        'papel' => ['criar' => PapelStoreRequest::class, 'atualizar' => PapelUpdateRequest::class],
        'usuario' => ['criar' => UsuarioStoreRequest::class, 'atualizar' => UsuarioUpdateRequest::class],
    ];

    public static function tipos(): array
    {
        return array_keys(self::MODELS);
    }

    public static function tipoDe(Model $model): ?string
    {
        return array_search($model::class, self::MODELS, true) ?: null;
    }

    public static function permissao(string $tipo, string $acao): string
    {
        return self::PERMISSOES[$tipo].'.'.$acao;
    }

    /** @return class-string<\Illuminate\Foundation\Http\FormRequest> */
    public static function request(string $tipo, string $acao): string
    {
        return self::REQUESTS[$tipo][$acao];
    }

    /**
     * Mesmo escopo dos controllers: tarefa, status e papel no projeto da sessão,
     * usuário na organização da sessão, os demais na organização (OrganizacaoScope)
     */
    public static function query(string $tipo, string $acao = 'visualizar'): Builder
    {
        return match ($tipo) {
            'tarefa' => Tarefa::query()->forSelectedProjeto(),
            'status' => Status::query()->forSelectedProjeto(),
            'papel' => Papel::query()->forSelectedProjeto(),
            'usuario' => Usuario::query()->paraUsuarioAutenticado("usuarios.{$acao}-entre-organizacoes"),
            default => self::MODELS[$tipo]::query(),
        };
    }
}
