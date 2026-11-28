<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    // O primeiro usuário de cada organização é o administrador; os demais são membros
    private const USUARIOS_POR_ORGANIZACAO = [
        'nexa-software' => [
            ['nome' => 'Admin', 'sobrenome' => 'User', 'usuario' => 'admin', 'email' => 'admin@test.com'],
            ['nome' => 'Lucas', 'sobrenome' => 'Oliveira', 'usuario' => 'lucas.oliveira', 'email' => 'lucas.oliveira@test.com'],
            ['nome' => 'Mariana', 'sobrenome' => 'Santos', 'usuario' => 'mariana.santos', 'email' => 'mariana.santos@test.com'],
            ['nome' => 'Rafael', 'sobrenome' => 'Costa', 'usuario' => 'rafael.costa', 'email' => 'rafael.costa@test.com'],
            ['nome' => 'Juliana', 'sobrenome' => 'Ferreira', 'usuario' => 'juliana.ferreira', 'email' => 'juliana.ferreira@test.com'],
            ['nome' => 'Pedro', 'sobrenome' => 'Almeida', 'usuario' => 'pedro.almeida', 'email' => 'pedro.almeida@test.com'],
        ],
        'atlas-logistica' => [
            ['nome' => 'Camila', 'sobrenome' => 'Rodrigues', 'usuario' => 'camila.rodrigues', 'email' => 'camila.rodrigues@test.com'],
            ['nome' => 'Gabriel', 'sobrenome' => 'Lima', 'usuario' => 'gabriel.lima', 'email' => 'gabriel.lima@test.com'],
            ['nome' => 'Fernanda', 'sobrenome' => 'Souza', 'usuario' => 'fernanda.souza', 'email' => 'fernanda.souza@test.com'],
            ['nome' => 'Thiago', 'sobrenome' => 'Pereira', 'usuario' => 'thiago.pereira', 'email' => 'thiago.pereira@test.com'],
            ['nome' => 'Amanda', 'sobrenome' => 'Nascimento', 'usuario' => 'amanda.nascimento', 'email' => 'amanda.nascimento@test.com'],
            ['nome' => 'Bruno', 'sobrenome' => 'Carvalho', 'usuario' => 'bruno.carvalho', 'email' => 'bruno.carvalho@test.com'],
        ],
        'vertice-marketing' => [
            ['nome' => 'Isabela', 'sobrenome' => 'Martins', 'usuario' => 'isabela.martins', 'email' => 'isabela.martins@test.com'],
            ['nome' => 'Diego', 'sobrenome' => 'Ribeiro', 'usuario' => 'diego.ribeiro', 'email' => 'diego.ribeiro@test.com'],
            ['nome' => 'Larissa', 'sobrenome' => 'Gomes', 'usuario' => 'larissa.gomes', 'email' => 'larissa.gomes@test.com'],
            ['nome' => 'Felipe', 'sobrenome' => 'Barbosa', 'usuario' => 'felipe.barbosa', 'email' => 'felipe.barbosa@test.com'],
            ['nome' => 'Carolina', 'sobrenome' => 'Araujo', 'usuario' => 'carolina.araujo', 'email' => 'carolina.araujo@test.com'],
            ['nome' => 'Helena', 'sobrenome' => 'Moraes', 'usuario' => 'helena.moraes', 'email' => 'helena.moraes@test.com'],
        ],
    ];

    public function run(int $organizacao_id): void
    {
        $now = now();
        $password = Hash::make('12345678');
        $slug = DB::table('organizacoes')->where('id', $organizacao_id)->value('slug');

        setPermissionsTeamId($organizacao_id);

        foreach (self::USUARIOS_POR_ORGANIZACAO[$slug] ?? [] as $i => $u) {
            $id = DB::table('usuarios')->insertGetId([
                ...$u,
                'password' => $password,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('organizacoes_usuarios')->insert([
                'organizacao_id' => $organizacao_id,
                'usuario_id' => $id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            Usuario::query()->find($id)->assignRole($i === 0 ? 'administrador' : 'membro');
        }
    }
}
