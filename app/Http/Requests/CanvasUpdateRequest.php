<?php

namespace App\Http\Requests;

use App\Models\Etapa;
use App\Models\Projeto;
use App\Models\Status;
use App\Models\Tarefa;
use Illuminate\Foundation\Http\FormRequest;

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

            // Nodes: binding opcional mas coerente
            'canvas_state.nodes.*.entity_type' => ['nullable', 'string'],
            'canvas_state.nodes.*.entity_id' => ['nullable', 'integer'],

            // Edges: id, source e target obrigatórios
            'canvas_state.edges.*.id' => ['required', 'string'],
            'canvas_state.edges.*.source' => ['required', 'string'],
            'canvas_state.edges.*.target' => ['required', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $state = $this->input('canvas_state', []);
                $nodes = $state['nodes'] ?? [];
                $edges = $state['edges'] ?? [];

                $this->validateUniqueNodeIds($validator, $nodes);
                $this->validateUniqueEdgeIds($validator, $edges);
                $this->validateEntityBindings($validator, $nodes);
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

    private function validateEntityBindings($validator, array $nodes): void
    {
        $allowedEntities = [
            'etapa' => Etapa::class,
            'tarefa' => Tarefa::class,
            'projeto' => Projeto::class,
            'status' => Status::class,
        ];

        foreach ($nodes as $i => $node) {
            $type = $node['entity_type'] ?? null;
            $id = $node['entity_id'] ?? null;

            // Ambos null → ok (nó sem binding)
            if ($type === null && $id === null) {
                continue;
            }

            // Um presente sem o outro → erro
            if ($type === null || $id === null) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_type",
                    'entity_type e entity_id devem ser informados juntos.'
                );

                continue;
            }

            // entity_type desconhecido
            if (! array_key_exists($type, $allowedEntities)) {
                $validator->errors()->add(
                    "canvas_state.nodes.{$i}.entity_type",
                    "entity_type '{$type}' não é suportado."
                );

                continue;
            }

            // Verifica existência via model para aplicar o OrganizacaoScope
            $model = $allowedEntities[$type];
            if (! $model::query()->whereKey($id)->exists()) {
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
