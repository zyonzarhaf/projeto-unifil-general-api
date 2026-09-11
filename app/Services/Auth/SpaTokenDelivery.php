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
        $lastDot = strrpos($token, '.');
        $payload = substr($token, 0, $lastDot);
        $signature = substr($token, $lastDot + 1);

        Cookie::queue($this->createCookie('token_payload', $payload, httpOnly: false));
        Cookie::queue($this->createCookie('token_signature', $signature, httpOnly: true));

        return null;
    }

    public function revoke(): void
    {
        Cookie::queue(Cookie::forget('token_payload'));
        Cookie::queue(Cookie::forget('token_signature'));
    }
}
