<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtapaSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();
        $metodologias = DB::table('metodologias')->where('organizacao_id', $organizacao_id)->get();

        $etapasMap = [
            'Scrum' => [
                ['descricao' => 'Product Backlog', 'ordem' => 1, 'duracao' => null],
                ['descricao' => 'Sprint Planning', 'ordem' => 2, 'duracao' => 1],
                ['descricao' => 'Sprint', 'ordem' => 3, 'duracao' => 14],
                ['descricao' => 'Sprint Review', 'ordem' => 4, 'duracao' => 1],
                ['descricao' => 'Sprint Retrospective', 'ordem' => 5, 'duracao' => 1],
            ],
            'Kanban' => [
                ['descricao' => 'To Do', 'ordem' => 1, 'duracao' => null],
                ['descricao' => 'In Progress', 'ordem' => 2, 'duracao' => null],
                ['descricao' => 'Done', 'ordem' => 3, 'duracao' => null],
            ],
            'Waterfall' => [
                ['descricao' => 'Requisitos', 'ordem' => 1, 'duracao' => 7],
                ['descricao' => 'Design', 'ordem' => 2, 'duracao' => 14],
                ['descricao' => 'Implementação', 'ordem' => 3, 'duracao' => 30],
                ['descricao' => 'Testes', 'ordem' => 4, 'duracao' => 14],
                ['descricao' => 'Implantação', 'ordem' => 5, 'duracao' => 7],
            ],
            'Agile' => [
                ['descricao' => 'Discovery', 'ordem' => 1, 'duracao' => 7],
                ['descricao' => 'Desenvolvimento', 'ordem' => 2, 'duracao' => 14],
                ['descricao' => 'Entrega', 'ordem' => 3, 'duracao' => 3],
            ],
        ];

        foreach ($metodologias as $met) {
            $etapas = $etapasMap[$met->descricao] ?? [];
            foreach ($etapas as $etapa) {
                DB::table('etapas')->insert([
                    'descricao' => $etapa['descricao'],
                    'metodologia_id' => $met->id,
                    'ordem' => $etapa['ordem'],
                    'duracao' => $etapa['duracao'],
                    'organizacao_id' => $organizacao_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
