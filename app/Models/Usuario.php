<?php

namespace App\Models;

use App\Models\Traits\ReferenciavelPeloCanvas;
use App\Notifications\ResetPasswordNotification;
use App\Services\OrganizacaoTeamResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, HasRoles, Notifiable, ReferenciavelPeloCanvas;

    protected $table = 'usuarios';

    protected $guard_name = 'api';

    protected $fillable = [
        'nome',
        'sobrenome',
        'usuario',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organizacoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Organizacao::class,
            'organizacoes_usuarios',
            'usuario_id',
            'organizacao_id'
        )->withTimestamps();
    }

    public function scopeParaUsuarioAutenticado(
        Builder $query,
        string $crossOrganizacaoAbility
    ): Builder {
        // Backoffice (super-administrador) enxerga todos os usuários
        if (Gate::allows($crossOrganizacaoAbility)) {
            return $query;
        }

        return $query->whereHas(
            'organizacoes',
            fn ($q) => $q->where('organizacao_id', app('current_organizacao_id'))
        );
    }

    public function isSuperAdministrador(): bool
    {
        return $this->papelNoTeam(OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR) === 'super-administrador';
    }

    public function papelNaOrganizacaoAtual(): ?string
    {
        return app()->bound('current_organizacao_id')
            ? $this->papelNoTeam(app('current_organizacao_id'))
            : null;
    }

    // Direto em model_has_roles: os papéis carregados dependem do team corrente
    private function papelNoTeam(int $teamId): ?string
    {
        return DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $this->id)
            ->where('model_has_roles.model_type', $this->getMorphClass())
            ->where('model_has_roles.team_id', $teamId)
            ->value('roles.name');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * @return array<string, mixed>
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
