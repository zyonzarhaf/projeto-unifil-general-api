<?php

namespace App\Services\Auth;

use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * Subject JWT sem estado para tokens anônimos
 * (ex.: cookie de CSRF antes da autenticação).
 */
class AnonymousSubject implements JWTSubject
{
    public function getJWTIdentifier(): string
    {
        return 'anonymous';
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
