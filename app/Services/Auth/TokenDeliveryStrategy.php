<?php

namespace App\Services\Auth;

interface TokenDeliveryStrategy
{
    /**
     * Claims que este transporte precisa embutir no JWT.
     *
     * @return array<string, mixed>
     */
    public function prepare(): array;

    /**
     * Entrega o token. Retorna o token visível ao cliente (API) ou null (SPA).
     */
    public function deliver(string $token): ?string;

    /**
     * Revoga a entrega anterior.
     */
    public function revoke(): void;
}
