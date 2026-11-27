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

        $usuario = Usuario::create([
            'nome' => 'Admin',
            'sobrenome' => 'User',
            'usuario' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
        ]);

        $organizacaoId = DB::table('organizacoes')->insertGetId([
            'nome' => 'Organização Padrão',
            'slug' => 'organizacao-padrao',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organizacoes_usuarios')->insert([
            'organizacao_id' => $organizacaoId,
            'usuario_id' => $usuario->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        setPermissionsTeamId($organizacaoId);
        $usuario->assignRole('administrador');

        $superAdministrador = Usuario::create([
            'nome' => 'Super',
            'sobrenome' => 'Administrador',
            'usuario' => 'superadmin',
            'email' => 'superadmin@test.com',
            'password' => Hash::make('12345678'),
        ]);

        setPermissionsTeamId(OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR);
        $superAdministrador->assignRole('super-administrador');
        setPermissionsTeamId($organizacaoId);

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
