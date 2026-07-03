<?php

namespace App\Services\Auth;

use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * A stateless JWT subject used for anonymous tokens
 * (e.g., CSRF cookie before authentication).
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
