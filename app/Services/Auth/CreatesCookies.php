<?php

namespace App\Services\Auth;

use Symfony\Component\HttpFoundation\Cookie;

/**
 * Cria cookies com os padrões da aplicação.
 */
trait CreatesCookies
{
    protected function createCookie(string $name, string $value, bool $httpOnly = true): Cookie
    {
        return cookie(
            $name,
            $value,
            config('session.lifetime'),
            '/',
            config('session.domain'),
            config('session.secure'),
            $httpOnly,
            false,
            config('session.same_site', 'Lax'),
        );
    }
}
