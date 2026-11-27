<?php

namespace App\Http\Requests;

use App\Services\Canvas\EntidadesDoCanvas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CanvasUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'canvas_state' => ['required', 'array'],
            'canvas_state.nodes' => ['present', 'array'],
            'canvas_state.edges' => ['present', 'array'],

            // Nodes: id obrigatório (unicidade validada em after)
            'canvas_state.nodes.*.id' => ['required', 'string'],

            // Nodes: binding opcional mas coerente. entity_ref aponta para a entidade
            // criada por uma operação deste save
            'canvas_state.nodes.*.entity_type' => ['nullable', 'string'],
            'canvas_state.nodes.*.entity_id' => ['nullable', 'integer'],
            'canvas_state.nodes.*.entity_ref' => ['nullable', 'string'],

            // Edges: id, source e target obrigatórios
            'canvas_state.edges.*.id' => ['required', 'string'],
            'canvas_state.edges.*.source' => ['required', 'string'],
            'canvas_state.edges.*.target' => ['required', 'string'],

            // Operações de CRUD despachadas para cada entidade, na ordem enviada.
            // dados são validados pelo FormRequest da entidade (CanvasService)
            'operacoes' => ['sometimes', 'array'],
            'operacoes.*.entidade' => ['required', 'string', Rule::in(EntidadesDoCanvas::tipos())],
            'operacoes.*.acao' => ['required', 'string', Rule::in(['criar', 'atualizar'])],
            'operacoes.*.id' => ['required_if:operacoes.*.acao,atualizar', 'prohibited_if:operacoes.*.acao,criar', 'integer'],
            'operacoes.*.ref' => ['nullable', 'string'],
            'operacoes.*.dados' => ['present', 'array'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $state = $this->input('canvas_state', []);
                $nodes = $state['nodes'] ?? [];
                $edges = $state['edges'] ?? [];
                $operacoes = $this->input('operacoes', []);

                if (! is_array($nodes) || ! is_array($edges) || ! is_array($operacoes)) {
                    return;
                }

                $refs = $this->validateOperacoes($validator, $operacoes);
                $this->validateUniqueNodeIds($validator, $nodes);
                $this->validateUniqueEdgeIds($validator, $edges);
                $this->validateEntityBindings($validator, $nodes, $refs);
                $this->validateEdgeReferences($validator, $nodes, $edges);
            },
        ];
    }

    private function validateUniqueNodeIds($validator, array $nodes): void
    {
        $ids = [];
        foreach ($nodes as $i => $node) {
            $id = $node['id'] ?? null;
            if ($id === null) {
                continue;
            }
            if (in_array($id, $ids, true)) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.id",
                    "O id '{$id}' está duplicado nos nodes."
                );
            }
            $ids[] = $id;
        }
    }

    private function validateUniqueEdgeIds($validator, array $edges): void
    {
        $ids = [];
        foreach ($edges as $i => $edge) {
            $id = $edge['id'] ?? null;
            if ($id === null) {
                continue;
            }
            if (in_array($id, $ids, true)) {
                $validator->errors()->add(
                    "canvas_state.edges.{$i}.id",
                    "O id '{$id}' está duplicado nos edges."
                );
            }
            $ids[] = $id;
        }
    }

    /**
     * refs únicas; {"ref": ...} nos dados só de operações anteriores
     *
     * @return array<string, string> ref => entidade
     */
    private function validateOperacoes($validator, array $operacoes): array
    {
        $refs = [];

        foreach ($operacoes as $i => $operacao) {
            if (! is_array($operacao)) {
                continue;
            }

            $dados = is_array($operacao['dados'] ?? null) ? $operacao['dados'] : [];

            foreach ($dados as $campo => $valor) {
                if (is_array($valor) && array_keys($valor) === ['ref'] && ! isset($refs[$valor['ref']])) {
                    $validator->errors()->add(
                        "operacoes.{$i}.dados.{$campo}",
                        "ref '{$valor['ref']}' não corresponde a nenhuma operação anterior."
                    );
                }
            }

            $ref = $operacao['ref'] ?? null;

            if (! is_string($ref)) {
                continue;
            }

            if (isset($refs[$ref])) {
                $validator->errors()->add(
                    "operacoes.{$i}.ref",
                    "A ref '{$ref}' está duplicada nas operações."
                );

                continue;
            }

            $refs[$ref] = $operacao['entidade'] ?? null;
        }

        return $refs;
    }

    /** @param  array<string, string>  $refs  ref => entidade */
    private function validateEntityBindings($validator, array $nodes, array $refs): void
    {
        foreach ($nodes as $i => $node) {
            $type = $node['entity_type'] ?? null;
            $id = $node['entity_id'] ?? null;
            $ref = $node['entity_ref'] ?? null;

            // Tudo null → ok (nó sem binding)
            if ($type === null && $id === null && $ref === null) {
                continue;
            }

            // Um presente sem o outro → erro
            if ($type === null || ($id === null && $ref === null)) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_type",
                    'entity_type e entity_id (ou entity_ref) devem ser informados juntos.'
                );

                continue;
            }

            if ($id !== null && $ref !== null) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_ref",
                    'Informe entity_id ou entity_ref, não ambos.'
                );

                continue;
            }

            // entity_type desconhecido
            if (! in_array($type, EntidadesDoCanvas::tipos(), true)) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_type",
                    "entity_type '{$type}' não é suportado."
                );

                continue;
            }

            if ($ref !== null) {
                if (($refs[$ref] ?? null) !== $type) {
                    $validator->errors()->add(
                        "canvas_state.nodes.{$i}.entity_ref",
                        "entity_ref '{$ref}' não corresponde a nenhuma operação de {$type}."
                    );
                }

                continue;
            }

            // Mesmo escopo do controller da entidade (projeto da sessão para tarefa, status e papel)
            if (! EntidadesDoCanvas::query($type)->whereKey($id)->exists()) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_id",
                    "Registro {$type}#{$id} não encontrado."
                );
            }
        }
    }

    private function validateEdgeReferences($validator, array $nodes, array $edges): void
    {
        $nodeIds = collect($nodes)->pluck('id')->filter()->all();

        foreach ($edges as $i => $edge) {
            $source = $edge['source'] ?? null;
            $target = $edge['target'] ?? null;

            if ($source !== null && ! in_array($source, $nodeIds, true)) {
                $validator->errors()->add(
                    "canvas_state.edges.{$i}.source",
                    "source '{$source}' não referencia nenhum node.id deste canvas."
                );
            }

            if ($target !== null && ! in_array($target, $nodeIds, true)) {
                $validator->errors()->add(
                    "canvas_state.edges.{$i}.target",
                    "target '{$target}' não referencia nenhum node.id deste canvas."
                );
            }
        }
    }
}
