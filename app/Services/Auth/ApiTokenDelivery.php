<?php

namespace App\Services\Auth;

class ApiTokenDelivery implements TokenDeliveryStrategy
{
    public function prepare(): array
    {
        return [];
    }

    public function deliver(string $token): ?string
    {
        return $token;
    }

    public function revoke(): void
    {
        //
    }
}
