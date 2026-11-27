<?php

use App\Services\OrganizacaoTeamResolver;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return [

    'models' => [

        /*
         * Usado pelo trait "HasPermissions" do pacote:
         * model Eloquent que busca as permissões. Normalmente é o "Permission",
         * mas pode ser qualquer um.
         *
         * O model precisa implementar o contrato
         * `Spatie\Permission\Contracts\Permission`.
         */

        'permission' => Permission::class,

        /*
         * Usado pelo trait "HasRoles" do pacote:
         * model Eloquent que busca os papéis. Normalmente é o "Role",
         * mas pode ser qualquer um.
         *
         * O model precisa implementar o contrato
         * `Spatie\Permission\Contracts\Role`.
         */

        'role' => Role::class,

        /*
         * Usado pelo recurso "Teams" do pacote:
         * model Eloquent que busca os teams. Normalmente é o "Team",
         * mas pode ser qualquer um.
         */
        'team' => null,

        /*
         * Model usado para resolver os IDs passados a syncModels, attachModels ou
         * detachModels pelo trait "HasModels". Com null, usa o model do guard.
         */
        'default_model' => null,
    ],

    'table_names' => [

        /*
         * Usado pelo trait "HasRoles" do pacote:
         * tabela de onde vêm os papéis. O padrão é simples, mas pode ser
         * trocado por qualquer tabela.
         */

        'roles' => 'roles',

        /*
         * Usado pelo trait "HasPermissions" do pacote:
         * tabela de onde vêm as permissões. O padrão é simples, mas pode ser
         * trocado por qualquer tabela.
         */

        'permissions' => 'permissions',

        /*
         * Usado pelo trait "HasPermissions" do pacote:
         * tabela das permissões dos models. O padrão é simples, mas pode ser
         * trocado por qualquer tabela.
         */

        'model_has_permissions' => 'model_has_permissions',

        /*
         * Usado pelo trait "HasRoles" do pacote:
         * tabela dos papéis dos models. O padrão é simples, mas pode ser
         * trocado por qualquer tabela.
         */

        'model_has_roles' => 'model_has_roles',

        /*
         * Usado pelo trait "HasRoles" do pacote:
         * tabela das permissões dos papéis. O padrão é simples, mas pode ser
         * trocado por qualquer tabela.
         */

        'role_has_permissions' => 'role_has_permissions',
    ],

    'column_names' => [
        /*
         * Para nomear os pivots relacionados de outra forma
         */
        'role_pivot_key' => null, // padrão 'role_id',
        'permission_pivot_key' => null, // padrão 'permission_id',

        /*
         * Para nomear a chave primária do model relacionado de outra forma que não
         * `model_id`.
         *
         * Útil, por exemplo, se as chaves primárias forem UUIDs; nesse caso, use
         * `model_uuid`.
         */

        'model_morph_key' => 'model_id',

        /*
         * Para usar teams quando a chave estrangeira do model relacionado não for
         * `team_id`.
         */

        'team_foreign_key' => 'team_id',
    ],

    /*
     * Com true, o método que verifica permissões é registrado no gate.
     * Use false para implementar uma verificação própria.
     */

    'register_permission_check_method' => true,

    /*
     * Com true, registra um listener de Laravel\Octane\Events\OperationTerminated
     * que recarrega as permissões a cada TickTerminated, TaskTerminated e RequestTerminated.
     * OBS.: na maioria dos casos é desnecessário, mas ajudou numa combinação Octane/Vapor.
     */
    'register_octane_reset_listener' => false,

    /*
     * Eventos disparados quando um papel ou permissão é atribuído/removido:
     * \Spatie\Permission\Events\RoleAttachedEvent
     * \Spatie\Permission\Events\RoleDetachedEvent
     * \Spatie\Permission\Events\PermissionAttachedEvent
     * \Spatie\Permission\Events\PermissionDetachedEvent
     *
     * Para ativar, use true e crie listeners para esses eventos.
     */
    'events_enabled' => false,

    /*
     * Recurso de teams.
     * Com true, o pacote implementa teams com a 'team_foreign_key'.
     * Para as migrations registrarem a 'team_foreign_key', ative antes de
     * rodar a migration.
     * Se a migration já rodou, crie outra que adicione a 'team_foreign_key'
     * a 'roles', 'model_has_roles' e 'model_has_permissions'
     * (veja a versão mais recente da migration do pacote)
     */

    'teams' => true,

    /*
     * Classe que resolve o team id das permissões
     */
    'team_resolver' => OrganizacaoTeamResolver::class,

    /*
     * Grant Client Credentials do Passport
     * Com true, o pacote usa o Client do Passport para verificar permissões
     */

    'use_passport_client_credentials' => false,

    /*
     * Com true, os nomes das permissões exigidas entram nas mensagens de exceção.
     * Em alguns contextos isso pode vazar informação, então o padrão é false,
     * por segurança.
     */

    'display_permission_in_exception' => false,

    /*
     * Com true, os nomes dos papéis exigidos entram nas mensagens de exceção.
     * Em alguns contextos isso pode vazar informação, então o padrão é false,
     * por segurança.
     */

    'display_role_in_exception' => false,

    /*
     * Por padrão, a busca de permissões com wildcard fica desligada.
     * A sintaxe suportada está na documentação.
     */

    'enable_wildcard_permission' => true,

    /*
     * Classe que interpreta as permissões com wildcard.
     * Para mudar os delimitadores, estenda a classe e informe o nome dela aqui.
     */
    // 'wildcard_permission' => Spatie\Permission\WildcardPermission::class,

    /* Configurações do cache */

    'cache' => [

        /*
         * Por padrão, as permissões ficam 24 horas em cache, para ganhar desempenho.
         * O cache é limpo automaticamente quando permissões ou papéis mudam.
         */

        'expiration_time' => DateInterval::createFromDateString('24 hours'),

        /*
         * Chave de cache que guarda as permissões.
         */

        'key' => 'spatie.permission.cache',

        /*
         * Opcionalmente, um driver de cache específico para permissões e papéis,
         * entre os `store` do cache.php. 'default' usa o `default` do cache.php.
         */

        'store' => 'default',
    ],
];
