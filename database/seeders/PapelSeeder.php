<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PapelSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();

        $papeis = ['Gerente de Projeto', 'Desenvolvedor', 'Designer', 'Analista', 'Tester'];

        foreach ($papeis as $descricao) {
            DB::table('papeis')->insert([
                'descricao' => $descricao,
                'organizacao_id' => $organizacao_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
