<?php

namespace Database\Seeders;

use App\Models\Usuario;
use App\Services\OrganizacaoTeamResolver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PapeisEPermissoesSeeder::class);

        $superAdministrador = Usuario::create([
            'nome' => 'Super',
            'sobrenome' => 'Administrador',
            'usuario' => 'superadmin',
            'email' => 'superadmin@test.com',
            'password' => Hash::make('12345678'),
        ]);

        setPermissionsTeamId(OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR);
        $superAdministrador->assignRole('super-administrador');

        // Usuários, projetos e tarefas de cada organização ficam nos seeders, indexados pelo slug
        $organizacoes = [
            ['nome' => 'Nexa Software', 'slug' => 'nexa-software'],
            ['nome' => 'Atlas Logística', 'slug' => 'atlas-logistica'],
            ['nome' => 'Vértice Marketing', 'slug' => 'vertice-marketing'],
        ];

        foreach ($organizacoes as $organizacao) {
            $organizacaoId = DB::table('organizacoes')->insertGetId([
                ...$organizacao,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->call([
                UsuarioSeeder::class,
                StatusSeeder::class,
                MetodologiaSeeder::class,
                PapelSeeder::class,
                EtapaSeeder::class,
                ProjetoSeeder::class,
                TarefaSeeder::class,
                ComentarioSeeder::class,
            ], parameters: ['organizacao_id' => $organizacaoId]);
        }
    }
}
