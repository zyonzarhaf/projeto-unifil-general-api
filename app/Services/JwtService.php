<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JwtService
{
    public function generateCsrfToken(): string
    {
        return Str::random(40);
    }

    public function createAnonymousToken(string $csrfToken): string
    {
        $anonymous = new class implements JWTSubject
        {
            public function getJWTIdentifier(): string
            {
                return 'anonymous';
            }

            /** @return array<string, mixed> */
            public function getJWTCustomClaims(): array
            {
                return [];
            }
        };

        return JWTAuth::customClaims(['csrf_token' => $csrfToken])->fromUser($anonymous);
    }

    public function createUserToken(Usuario $user, string $csrfToken): string
    {
        return JWTAuth::customClaims(['csrf_token' => $csrfToken])->fromUser($user);
    }

    public function createTenantToken(
        Usuario $user,
        int $tenantId,
        string $csrfToken
    ): string {
        return JWTAuth::customClaims([
            'csrf_token' => $csrfToken,
            'tenant_id' => $tenantId,
        ])->fromUser($user);
    }

    private function clearFactoryClaims(): void
    {
        $jwt = app('tymon.jwt.auth');
        $jwtReflection = new \ReflectionClass($jwt);
        $jwtCustomClaimsProp = $jwtReflection->getProperty('customClaims');
        $jwtCustomClaimsProp->setAccessible(true);
        $jwtCustomClaimsProp->setValue($jwt, []);

        $factory = JWTAuth::factory();
        $reflection = new \ReflectionClass($factory);

        $customClaimsProp = $reflection->getProperty('customClaims');
        $customClaimsProp->setAccessible(true);
        $customClaimsProp->setValue($factory, []);

        $claimsProp = $reflection->getProperty('claims');
        $claimsProp->setAccessible(true);
        $claimsProp->setValue(
            $factory,
            new \PHPOpenSourceSaver\JWTAuth\Claims\Collection
        );
    }

    public function createTokenWithClaims(
        Usuario $user,
        array $claims
    ): string {
        JWTAuth::unsetToken();
        $this->clearFactoryClaims();

        $token = JWTAuth::claims($claims)->fromUser($user);

        $this->clearFactoryClaims();

        return $token;
    }

    public function blacklistCurrentToken(): void
    {
        try {
            if (JWTAuth::getToken()) {
                JWTAuth::invalidate();
            }
        } catch (\Exception) {
        } finally {
            JWTAuth::unsetToken();
        }
    }

    public function getClaim(string $key): mixed
    {
        try {
            return JWTAuth::parseToken()->getPayload()->get($key);
        } catch (\Exception) {
            return null;
        }
    }

    public function isSpaRequest(): bool
    {
        return $this->getClaim('csrf_token') !== null;
    }
}
