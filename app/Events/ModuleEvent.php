<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ModuleEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $tenantId,
        public string $module,
        public string $action,
        public array $item
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('tenant.' . $this->tenantId)];
    }

    public function broadcastAs(): string
    {
        // Emite: "clients.created", "clients.updated", "clients.deleted"
        return "{$this->module}.{$this->action}";
    }

    public function broadcastWith(): array
    {
        return [
            'module' => $this->module,
            'action' => $this->action,
            'item'   => $this->item,
        ];
    }
}