<?php

namespace App\Events;

use App\Events\Concerns\TransmiteAposCommit;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Entidade vinculada a nós do canvas mudou (por qualquer CRUD). Só ids: o front
 * busca o canvas de novo, com as permissões de quem está vendo
 */
class EntidadeDoCanvasAlterada implements ShouldBroadcastNow
{
    use InteractsWithSockets, TransmiteAposCommit;

    /** @param  list<int>  $projetoIds  Projetos cujo canvas referencia a entidade */
    public function __construct(
        public string $entityType,
        public int $entityId,
        public array $projetoIds,
    ) {}

    /** @return list<PresenceChannel> */
    public function broadcastOn(): array
    {
        return array_map(fn (int $projetoId) => new PresenceChannel("projeto.{$projetoId}.canvas"), $this->projetoIds);
    }

    public function broadcastAs(): string
    {
        return 'canvas.entidade-alterada';
    }

    public function broadcastWith(): array
    {
        return [
            'entity_type' => $this->entityType,
            'entity_id' => $this->entityId,
            'usuario_id' => auth('api')->id(),
        ];
    }
}
