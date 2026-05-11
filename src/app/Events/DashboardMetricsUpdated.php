<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class DashboardMetricsUpdated implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly int $projectId,
        public readonly array $eventsPerMinute,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('dashboard.project.' . $this->projectId);
    }

    public function broadcastAs(): string
    {
        return 'dashboard.metrics.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'projectId' => $this->projectId,
            'eventsPerMinute' => $this->eventsPerMinute,
        ];
    }
}
