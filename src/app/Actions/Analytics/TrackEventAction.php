<?php

declare(strict_types=1);

namespace App\Actions\Analytics;

use App\DTO\Analytics\TrackEventData;
use App\Models\ClickHouse\Event;
use Illuminate\Support\Str;

final readonly class TrackEventAction
{
    public function handle(TrackEventData $data): void
    {
        Event::query()->insert([
            'event_id' => (string) Str::uuid(),
            'project_id' => $data->projectId,
            'user_id' => $data->userId,
            'session_id' => $data->sessionId,
            'event_name' => $data->eventName->value,
            'url' => $data->url,
            'referrer' => $data->referrer,
            'user_agent' => $data->userAgent,
            'ip' => $data->ip,
            'product_id' => $data->productId,
            'order_id' => $data->orderId,
            'amount' => $data->amount,
            'currency' => $data->currency,
            'status_code' => $data->statusCode,
            'properties' => json_encode(
                $data->properties,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),
            'occurred_at' => $data->occurredAt()->format('Y-m-d H:i:s'),
        ]);
    }
}
