<?php

namespace App\Models\Traits;

use App\Events\EntidadeDoCanvasAlterada;
use App\Exceptions\EntidadeReferenciadaNoCanvasException;
use App\Models\CanvasVinculo;
use App\Models\Projeto;
use App\Services\Canvas\EntidadesDoCanvas;
use Illuminate\Database\Eloquent\Model;

/**
 * Entidade que nós do canvas podem referenciar: não é excluída enquanto
 * referenciada e avisa os canvas que a referenciam quando muda
 */
trait ReferenciavelPeloCanvas
{
    /** Mudanças que não interessam aos canvas (o próprio canvas do projeto) */
    private const CAMPOS_IGNORADOS_PELO_CANVAS = ['canvas_state', 'updated_at'];

    protected static function bootReferenciavelPeloCanvas(): void
    {
        static::deleting(function (Model $model) {
            // O canvas do próprio projeto é excluído junto com ele
            $projetoIds = static::projetosCujoCanvasReferencia($model, incluirOProprio: false);

            if ($projetoIds !== []) {
                throw new EntidadeReferenciadaNoCanvasException($model, $projetoIds);
            }
        });

        static::updated(function (Model $model) {
            if (array_diff(array_keys($model->getChanges()), self::CAMPOS_IGNORADOS_PELO_CANVAS) === []) {
                return;
            }

            $projetoIds = static::projetosCujoCanvasReferencia($model, incluirOProprio: true);

            if ($projetoIds !== []) {
                EntidadeDoCanvasAlterada::transmitir(EntidadesDoCanvas::tipoDe($model), $model->getKey(), $projetoIds);
            }
        });
    }

    /** @return list<int> */
    private static function projetosCujoCanvasReferencia(Model $model, bool $incluirOProprio): array
    {
        return CanvasVinculo::query()
            ->where('entity_type', EntidadesDoCanvas::tipoDe($model))
            ->where('entity_id', $model->getKey())
            ->when(
                ! $incluirOProprio && $model instanceof Projeto,
                fn ($query) => $query->where('projeto_id', '!=', $model->getKey())
            )
            ->pluck('projeto_id')
            ->all();
    }
}
