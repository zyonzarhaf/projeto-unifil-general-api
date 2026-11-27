<?php

namespace App\Services;

use PHPOpenSourceSaver\JWTAuth\Claims\Collection;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use PHPOpenSourceSaver\JWTAuth\JWT;

/**
 * Operações de baixo nível do JWT: criar, invalidar e ler claims.
 */
class JwtService
{
    /**
     * @param  array<string, mixed>  $claims
     * @param  array<int, string>  $compressClaims  Claims comprimidas com DEFLATE + base64url
     */
    public function createToken(JWTSubject $subject, array $claims, array $compressClaims = []): string
    {
        foreach ($compressClaims as $key) {
            if (isset($claims[$key]) && is_array($claims[$key])) {
                $claims[$key] = $this->deflate($claims[$key]);
            }
        }

        $this->jwt()->unsetToken();
        $this->clearFactoryClaims();

        $token = $this->jwt()->claims($claims)->fromUser($subject);

        $this->clearFactoryClaims();

        return $token;
    }

    /**
     * Comprime uma claim de array com DEFLATE puro (RFC 1951) + base64url.
     */
    private function deflate(array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES);
        $deflated = gzdeflate($json, 9);

        return rtrim(strtr(base64_encode($deflated), '+/', '-_'), '=');
    }

    public function blacklistCurrentToken(): void
    {
        try {
            if ($this->jwt()->getToken()) {
                $this->jwt()->invalidate();
            }
        } catch (\Exception) {
            // O token pode já estar inválido
        } finally {
            $this->jwt()->unsetToken();
        }
    }

    public function getClaim(string $key): mixed
    {
        try {
            return $this->jwt()->parseToken()->getPayload()->get($key);
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getCustomClaims(): array
    {
        try {
            $payload = $this->jwt()->parseToken()->getPayload()->toArray();
            $standard = ['iss', 'iat', 'exp', 'nbf', 'jti', 'sub', 'prv'];

            return array_diff_key($payload, array_flip($standard));
        } catch (\Exception) {
            return [];
        }
    }

    protected function jwt(): JWT
    {
        return app('tymon.jwt.auth');
    }

    private function clearFactoryClaims(): void
    {
        $jwt = $this->jwt();
        $reflection = new \ReflectionClass($jwt);
        $customClaimsProp = $reflection->getProperty('customClaims');
        $customClaimsProp->setAccessible(true);
        $customClaimsProp->setValue($jwt, []);

        $factory = $jwt->factory();
        $factoryReflection = new \ReflectionClass($factory);

        $factoryCustomClaimsProp = $factoryReflection->getProperty('customClaims');
        $factoryCustomClaimsProp->setAccessible(true);
        $factoryCustomClaimsProp->setValue($factory, []);

        $claimsProp = $factoryReflection->getProperty('claims');
        $claimsProp->setAccessible(true);
        $claimsProp->setValue($factory, new Collection);
    }
}
