<?php

namespace App\Events\Concerns;

use Illuminate\Support\Facades\DB;

trait TransmiteAposCommit
{
    /**
     * Transmite só depois do commit (rollback não avisa ninguém), exceto para quem
     * fez a alteração (X-Socket-ID). Falha no Reverb é reportada sem derrubar a requisição
     */
    public static function transmitir(mixed ...$argumentos): void
    {
        DB::afterCommit(fn () => rescue(function () use ($argumentos) {
            $evento = new static(...$argumentos);
            $evento->dontBroadcastToCurrentUser();

            event($evento);
        }));
    }
}
