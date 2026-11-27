<?php

namespace App\Events;

use App\Events\Concerns\TransmiteAposCommit;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Canvas salvo. Só ids: o front busca o canvas de novo, com as permissões de quem está vendo
 */
class CanvasAtualizado implements ShouldBroadcastNow
{
    use InteractsWithSockets, TransmiteAposCommit;

    /** @param  list<array{entity_type: string, entity_id: int, acao: string}>  $operacoes */
    public function __construct(
        public int $projetoId,
        public int $usuarioId,
        public array $operacoes,
    ) {}

    public function broadcastOn(): PresenceChannel
    {
        return new PresenceChannel("projeto.{$this->projetoId}.canvas");
    }

    public function broadcastAs(): string
    {
        return 'canvas.atualizado';
    }

    public function broadcastWith(): array
    {
        return [
            'usuario_id' => $this->usuarioId,
            'operacoes' => $this->operacoes,
        ];
    }
}
