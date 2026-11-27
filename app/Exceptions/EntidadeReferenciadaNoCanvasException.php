<?php

namespace App\Exceptions;

use App\Models\Projeto;
use App\Services\Canvas\EntidadesDoCanvas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class EntidadeReferenciadaNoCanvasException extends RuntimeException
{
    /** @param  list<int>  $projetoIds */
    public function __construct(Model $model, array $projetoIds)
    {
        parent::__construct($this->mensagem($model, $projetoIds));
    }

    public function render(): JsonResponse
    {
        return response()->json(['error' => $this->getMessage()], 409);
    }

    /** @param  list<int>  $projetoIds */
    private function mensagem(Model $model, array $projetoIds): string
    {
        // Só os títulos que a sessão enxerga (OrganizacaoScope); os demais entram na contagem
        $titulos = Projeto::query()->whereIn('id', $projetoIds)->orderBy('titulo')->pluck('titulo');
        $outros = count($projetoIds) - $titulos->count();

        $projetos = $titulos->map(fn ($titulo) => "\"{$titulo}\"")
            ->when($outros > 0, fn ($lista) => $lista->push("{$outros} projeto(s) de outra(s) organização(ões)"))
            ->join(', ', ' e ');

        return sprintf(
            'Não é possível excluir: %s #%d está vinculado ao canvas de %s. Desvincule no canvas antes de excluir.',
            EntidadesDoCanvas::tipoDe($model),
            $model->getKey(),
            $projetos
        );
    }
}
