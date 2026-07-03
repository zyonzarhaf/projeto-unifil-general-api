<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodologiaSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();

        $metodologias = ['Scrum', 'Kanban', 'Waterfall', 'Agile'];

        foreach ($metodologias as $descricao) {
            DB::table('metodologias')->insert([
                'descricao' => $descricao,
                'organizacao_id' => $organizacao_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
