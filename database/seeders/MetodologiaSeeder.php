<?php

namespace Database\Seeders;

use App\Models\Metodologia;
use Illuminate\Database\Seeder;

class MetodologiaSeeder extends Seeder
{
    public function run(): void
    {
        $metodologias = [
            ['nome' => 'Scrum'],
            ['nome' => 'Kanban'],
            ['nome' => 'Waterfall'],
            ['nome' => 'Agile'],
        ];

        foreach ($metodologias as $metodologia) {
            Metodologia::create($metodologia);
        }
    }
}
