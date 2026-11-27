<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    private const PAPEIS = [
        'super-admin' => 'super-administrador',
        'admin' => 'administrador',
    ];

    private const PERMISSOES = [
        'comentarios.access' => 'comentarios.acessar',
        'etapas.access' => 'etapas.acessar',
        'metodologias.access' => 'metodologias.acessar',
        'metodologias.list' => 'metodologias.listar',
        'metodologias.show' => 'metodologias.visualizar',
        'organizacao-context.access' => 'contexto-organizacao.acessar',
        'organizacao-context.list' => 'contexto-organizacao.listar',
        'organizacao-context.update' => 'contexto-organizacao.atualizar',
        'organizacoes.access' => 'organizacoes.acessar',
        'papeis.access' => 'papeis.acessar',
        'projeto-context.list' => 'contexto-projeto.listar',
        'projeto-context.update' => 'contexto-projeto.atualizar',
        'projetos.access' => 'projetos.acessar',
        'status.access' => 'status.acessar',
        'tarefas.access' => 'tarefas.acessar',
        'usuarios.access' => 'usuarios.acessar',
        'usuarios.access-cross-organizacao' => 'usuarios.acessar-entre-organizacoes',
        'usuarios.assign-organizacoes' => 'usuarios.atribuir-organizacoes',
        'usuarios.assign-role-admin' => 'usuarios.atribuir-papel-administrador',
        'usuarios.create' => 'usuarios.criar',
        'usuarios.delete' => 'usuarios.excluir',
        'usuarios.delete-cross-organizacao' => 'usuarios.excluir-entre-organizacoes',
        'usuarios.list' => 'usuarios.listar',
        'usuarios.list-cross-organizacao' => 'usuarios.listar-entre-organizacoes',
        'usuarios.show' => 'usuarios.visualizar',
        'usuarios.show-cross-organizacao' => 'usuarios.visualizar-entre-organizacoes',
        'usuarios.update' => 'usuarios.atualizar',
        'usuarios.update-cross-organizacao' => 'usuarios.atualizar-entre-organizacoes',
        'usuarios.view-organizacoes' => 'usuarios.visualizar-organizacoes',
    ];

    public function up(): void
    {
        $tableNames = config('permission.table_names');

        foreach (self::PAPEIS as $antigo => $novo) {
            $this->renomear($tableNames['roles'], 'role_id', [$tableNames['model_has_roles'], $tableNames['role_has_permissions']], $antigo, $novo);
        }

        foreach (self::PERMISSOES as $antigo => $novo) {
            $this->renomear($tableNames['permissions'], 'permission_id', [$tableNames['model_has_permissions'], $tableNames['role_has_permissions']], $antigo, $novo);
        }

        // Removida por redundância: o papel passou a ser sempre exposto
        DB::table($tableNames['permissions'])->where('name', 'usuarios.view-role')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        $tableNames = config('permission.table_names');

        foreach (self::PAPEIS as $antigo => $novo) {
            $this->renomear($tableNames['roles'], 'role_id', [$tableNames['model_has_roles'], $tableNames['role_has_permissions']], $novo, $antigo);
        }

        foreach (self::PERMISSOES as $antigo => $novo) {
            $this->renomear($tableNames['permissions'], 'permission_id', [$tableNames['model_has_permissions'], $tableNames['role_has_permissions']], $novo, $antigo);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Renomeia o registro; se o nome novo já existir (seeder rodado antes),
     * move os vínculos para ele e apaga o antigo.
     *
     * @param  list<string>  $pivots
     */
    private function renomear(string $tabela, string $chave, array $pivots, string $antigo, string $novo): void
    {
        $idAntigo = DB::table($tabela)->where('name', $antigo)->value('id');

        if (! $idAntigo) {
            return;
        }

        $idNovo = DB::table($tabela)->where('name', $novo)->value('id');

        if (! $idNovo) {
            DB::table($tabela)->where('id', $idAntigo)->update(['name' => $novo, 'updated_at' => now()]);

            return;
        }

        foreach ($pivots as $pivot) {
            $linhas = DB::table($pivot)->where($chave, $idAntigo)->get()
                ->map(fn ($linha) => array_merge((array) $linha, [$chave => $idNovo]))
                ->all();

            DB::table($pivot)->insertOrIgnore($linhas);
        }

        DB::table($tabela)->where('id', $idAntigo)->delete();
    }
};
