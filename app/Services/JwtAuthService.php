<?php

namespace App\Services;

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

        $claims = $this->delivery->prepare();
        $token = $this->jwtService->createToken($user, $claims);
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
        $claims = array_merge($existingClaims, $deliveryClaims);

        $token = $this->jwtService->createToken($user, $claims);

        return $this->delivery->deliver($token);
    }
}
