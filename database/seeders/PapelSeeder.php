<?php

namespace Database\Seeders;

use App\Models\Papel;
use Illuminate\Database\Seeder;

class PapelSeeder extends Seeder
{
    public function run(): void
    {
        $papeis = [
            ['nome' => 'Gerente de Projeto'],
            ['nome' => 'Desenvolvedor'],
            ['nome' => 'Designer'],
            ['nome' => 'Analista'],
            ['nome' => 'Tester'],
        ];

        foreach ($papeis as $papel) {
            Papel::create($papel);
        }
    }
}
