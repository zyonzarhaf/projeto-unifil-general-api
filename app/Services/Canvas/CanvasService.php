<?php

namespace App\Services\Canvas;

use App\Events\CanvasAtualizado;
use App\Http\Requests\CanvasUpdateRequest;
use App\Models\CanvasVinculo;
use App\Models\Etapa;
use App\Models\Metodologia;
use App\Models\Papel;
use App\Models\Projeto;
use App\Models\Status;
use App\Models\Tarefa;
use App\Services\UsuarioService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\InputBag;

/**
 * Salva o canvas do projeto e despacha as operações de CRUD para cada entidade,
 * com as mesmas permissões, requests e regras dos controllers delas
 */
class CanvasService
{
    public function __construct(protected UsuarioService $usuarioService) {}

    /**
     * Executa as operações na ordem enviada, troca entity_ref pelo id criado, salva
     * o canvas e sincroniza os vínculos. Tudo ou nada
     *
     * @return array<string, array{entity_type: string, entity_id: int}> refs resolvidas
     */
    public function salvar(Projeto $projeto, CanvasUpdateRequest $request): array
    {
        [$refs, $resumo] = DB::transaction(function () use ($projeto, $request) {
            $refs = [];
            $resumo = [];

            foreach ($request->input('operacoes', []) as $i => $operacao) {
                $model = $this->executar($request, $i, $operacao, $refs);
                $vinculo = ['entity_type' => $operacao['entidade'], 'entity_id' => $model->getKey()];

                if (isset($operacao['ref'])) {
                    $refs[$operacao['ref']] = $vinculo;
                }

                $resumo[] = $vinculo + ['acao' => $operacao['acao']];
            }

            // input() em vez de validated(): validated() descarta os campos sem regra
            // (position, data, type...), que o front precisa de volta
            $projeto->canvas_state = $this->resolverRefsDosNos($request->input('canvas_state'), $refs);
            $projeto->save();

            $this->sincronizarVinculos($projeto);

            return [$refs, $resumo];
        });

        CanvasAtualizado::transmitir($projeto->id, $request->user()->id, $resumo);

        return $refs;
    }

    /** @param  array<string, array{entity_type: string, entity_id: int}>  $refs */
    private function executar(Request $request, int $i, array $operacao, array $refs): Model
    {
        $tipo = $operacao['entidade'];
        $acao = $operacao['acao'];

        Gate::authorize(EntidadesDoCanvas::permissao($tipo, $acao));

        $model = $acao === 'atualizar' ? $this->buscar($request, $i, $tipo, (int) $operacao['id']) : null;

        $form = $this->formRequest(
            $request,
            EntidadesDoCanvas::request($tipo, $acao),
            $this->resolverRefsDosDados($operacao['dados'], $refs),
            $tipo,
            $model?->getKey(),
            $i
        );

        return $acao === 'criar' ? $this->criar($tipo, $form) : $this->atualizar($tipo, $model, $form);
    }

    private function buscar(Request $request, int $i, string $tipo, int $id): Model
    {
        // Auto-edição reemite o token: fica no PUT /usuarios/{usuario}
        if ($tipo === 'usuario' && $id === $request->user()->id) {
            throw ValidationException::withMessages([
                "operacoes.{$i}.id" => 'O próprio usuário não é editado pelo canvas.',
            ]);
        }

        return EntidadesDoCanvas::query($tipo, 'atualizar')->find($id)
            ?? throw ValidationException::withMessages([
                "operacoes.{$i}.id" => "Registro {$tipo}#{$id} não encontrado.",
            ]);
    }

    /**
     * O FormRequest da entidade, como se a requisição fosse para o controller dela:
     * mesmo usuário, dados da operação e o id no parâmetro de rota ({usuario}, {etapa}...)
     *
     * @param  class-string<FormRequest>  $classe
     */
    private function formRequest(Request $origem, string $classe, array $dados, string $tipo, ?int $id, int $i): FormRequest
    {
        $form = $classe::createFrom($origem);

        // createFrom compartilha o corpo JSON com a requisição de origem
        $form->setJson(new InputBag($dados));
        $form->request = new InputBag($dados);
        $form->query = new InputBag;

        $rota = clone $origem->route();
        $rota->setParameter($tipo, $id);
        $form->setRouteResolver(fn () => $rota);

        $form->setContainer(app())->setRedirector(app('redirect'));

        try {
            $form->validateResolved();
        } catch (ValidationException $e) {
            throw ValidationException::withMessages(
                collect($e->errors())->mapWithKeys(fn ($mensagens, $campo) => ["operacoes.{$i}.dados.{$campo}" => $mensagens])->all()
            );
        }

        return $form;
    }

    private function criar(string $tipo, FormRequest $form): Model
    {
        return match ($tipo) {
            'projeto' => (new Projeto)->createProjeto($form),
            'metodologia' => (new Metodologia)->createMetodologia($form),
            'etapa' => (new Etapa)->createEtapa($form),
            'tarefa' => (new Tarefa)->createTarefa($form),
            'status' => (new Status)->createStatus($form),
            'papel' => (new Papel)->createPapel($form),
            'usuario' => $this->usuarioService->criar($form),
        };
    }

    private function atualizar(string $tipo, Model $model, FormRequest $form): Model
    {
        return match ($tipo) {
            'projeto' => $model->updateProjeto($form),
            'metodologia' => $model->updateMetodologia($form),
            'etapa' => $model->updateEtapa($form),
            'tarefa' => $model->updateTarefa($form),
            'status' => $model->updateStatus($form),
            'papel' => $model->updatePapel($form),
            'usuario' => $this->usuarioService->atualizar($form, $model),
        };
    }

    /**
     * {"ref": "tmp-1"} em um campo vira o id da entidade criada pela operação anterior
     * (ex.: etapa na metodologia criada no mesmo save)
     */
    private function resolverRefsDosDados(array $dados, array $refs): array
    {
        return array_map(
            fn ($valor) => is_array($valor) && array_keys($valor) === ['ref']
                ? $refs[$valor['ref']]['entity_id']
                : $valor,
            $dados
        );
    }

    private function resolverRefsDosNos(array $state, array $refs): array
    {
        $state['nodes'] = array_map(function (array $node) use ($refs) {
            if (isset($node['entity_ref'])) {
                $node['entity_id'] = $refs[$node['entity_ref']]['entity_id'];
            }

            unset($node['entity_ref']);

            return $node;
        }, $state['nodes']);

        return $state;
    }

    private function sincronizarVinculos(Projeto $projeto): void
    {
        $vinculos = collect($projeto->canvas_state['nodes'])
            ->filter(fn (array $node) => isset($node['entity_type'], $node['entity_id']))
            ->map(fn (array $node) => [
                'projeto_id' => $projeto->id,
                'entity_type' => $node['entity_type'],
                'entity_id' => (int) $node['entity_id'],
            ])
            ->unique(fn (array $vinculo) => $vinculo['entity_type'].'#'.$vinculo['entity_id'])
            ->values()
            ->all();

        $projeto->canvasVinculos()->delete();
        CanvasVinculo::query()->insert($vinculos);
    }
}
