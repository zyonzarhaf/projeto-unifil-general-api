<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['nome' => 'Pendente'],
            ['nome' => 'Em Andamento'],
            ['nome' => 'Concluído'],
            ['nome' => 'Cancelado'],
        ];

        foreach ($statuses as $status) {
            Status::create($status);
        }
    }
}
