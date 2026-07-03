<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();

        $statuses = ['Pendente', 'Em Andamento', 'Concluído', 'Cancelado'];

        foreach ($statuses as $descricao) {
            DB::table('status')->insert([
                'descricao' => $descricao,
                'organizacao_id' => $organizacao_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
