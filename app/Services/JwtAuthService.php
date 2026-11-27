<?php

namespace App\Services;

use App\Models\Usuario;
use App\Services\Auth\TokenDeliveryStrategy;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class JwtAuthService
{
    public function __construct(
        protected JwtService $jwtService,
        protected TokenDeliveryStrategy $delivery,
        protected UserProvider $userProvider,
    ) {}

    /**
     * @return array{user: Authenticatable&JWTSubject, token: ?string}
     */
    public function login(string $email, string $password): array
    {
        $user = $this->userProvider->retrieveByCredentials(['email' => $email]);

        if (! $user || ! $this->userProvider->validateCredentials($user, ['password' => $password])) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas'],
            ]);
        }

        $this->jwtService->blacklistCurrentToken();

        // Login não tem organização: só o super-administrador sai com permissões
        setPermissionsTeamId(OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR);

        $claims = array_merge($this->delivery->prepare(), $this->claimsDoUsuario($user), [
            'usuario_papel' => $user->isSuperAdministrador() ? 'super-administrador' : null,
            'organizacao_id' => null,
            'organizacao_nome' => null,
            'projeto_id' => null,
            'projeto_titulo' => null,
            'permissions' => $user->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);
        $token = $this->jwtService->createToken($user, $claims, ['permissions']);
        $visibleToken = $this->delivery->deliver($token);

        return [
            'user' => $user,
            'token' => $visibleToken,
        ];
    }

    public function logout(): void
    {
        $this->jwtService->blacklistCurrentToken();
        $this->delivery->revoke();
    }

    public function refresh(Authenticatable&JWTSubject $user): ?string
    {
        $existingClaims = $this->jwtService->getCustomClaims();

        $this->jwtService->blacklistCurrentToken();

        $deliveryClaims = $this->delivery->prepare();
        $claims = array_merge($existingClaims, $deliveryClaims, [
            'permissions' => $user->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);

        $token = $this->jwtService->createToken($user, $claims, ['permissions']);

        return $this->delivery->deliver($token);
    }

    /** Reemite o token com os dados atuais do usuário, mantendo organização e projeto */
    public function reemitir(Usuario $user): ?string
    {
        $existingClaims = $this->jwtService->getCustomClaims();

        $this->jwtService->blacklistCurrentToken();

        $claims = array_merge($existingClaims, $this->delivery->prepare(), $this->claimsDoUsuario($user), [
            'permissions' => $user->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);

        $token = $this->jwtService->createToken($user, $claims, ['permissions']);

        return $this->delivery->deliver($token);
    }

    /** @return array<string, mixed> */
    private function claimsDoUsuario(Usuario $user): array
    {
        return [
            'usuario_nome' => $user->nome,
            'usuario_sobrenome' => $user->sobrenome,
            'usuario_usuario' => $user->usuario,
            'usuario_email' => $user->email,
        ];
    }
}
