<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tenant extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        'nome',
        'slug',
        'database',
        'db_driver',
        'db_host',
        'db_port',
        'db_username',
        'db_password',
        'email',
        'cpf_cnpj',
    ];

    protected $hidden = ['db_password'];

    protected function casts(): array
    {
        return [
            'db_password' => 'encrypted',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'tenants_usuarios',
            'tenant_id',
            'usuario_id'
        )
            ->withPivot('role')
            ->withTimestamps();
    }

    public function hasDedicatedDatabase(): bool
    {
        return ! empty($this->database);
    }

    public function getDatabaseConfig(): array
    {
        $driver = $this->db_driver ?: 'mysql';
        $defaultConn = config(
            "database.connections.{$driver}",
            config('database.connections.mysql')
        );

        return [
            'driver' => $driver,
            'database' => $this->database,
            'host' => $this->db_host ?: $defaultConn['host'] ?? '127.0.0.1',
            'port' => $this->db_port ?: $defaultConn['port'] ?? '3306',
            'username' => $this->db_username ?: $defaultConn['username'] ?? 'root',
            'password' => $this->db_password ?: $defaultConn['password'] ?? '',
        ];
    }
}
