<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class SpaTokenDelivery implements TokenDeliveryStrategy
{
    use CreatesCookies;

    private string $csrfToken;

    public function prepare(): array
    {
        $this->csrfToken = Str::random(40);

        return ['csrf_token' => $this->csrfToken];
    }

    public function deliver(string $token): ?string
    {
        Cookie::queue($this->createCookie('token', $token, httpOnly: true));
        Cookie::queue($this->createCookie('XSRF-TOKEN', $this->csrfToken, httpOnly: false));

        return null;
    }

    public function revoke(): void
    {
        Cookie::queue(Cookie::forget('token'));
        Cookie::queue(Cookie::forget('XSRF-TOKEN'));
    }
}
