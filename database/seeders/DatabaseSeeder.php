<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = Usuario::create([
            'nome' => 'Admin',
            'sobrenome' => 'User',
            'usuario' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
        ]);

        $tenantId = DB::table('tenants')->insertGetId([
            'nome' => 'Tenant Padrão',
            'slug' => 'tenant-padrao',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tenants_usuarios')->insert([
            'tenant_id' => $tenantId,
            'usuario_id' => $usuario->id,
            'role' => 'owner',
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
        ], parameters: ['tenant_id' => $tenantId]);
    }
}
