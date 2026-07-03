<?php

namespace App\Services\Auth;

use Symfony\Component\HttpFoundation\Cookie;

/**
 * Provides cookie creation with application-level defaults.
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
