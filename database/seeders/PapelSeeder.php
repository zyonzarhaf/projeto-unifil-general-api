<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PapelSeeder extends Seeder
{
    public function run(int $tenant_id): void
    {
        $now = now();

        $papeis = ['Gerente de Projeto', 'Desenvolvedor', 'Designer', 'Analista', 'Tester'];

        foreach ($papeis as $descricao) {
            DB::table('papeis')->insert([
                'descricao' => $descricao,
                'tenant_id' => $tenant_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
