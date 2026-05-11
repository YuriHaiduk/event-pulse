<?php

declare(strict_types=1);

namespace App\DTO\Analytics;

use App\Enums\AnalyticsEventName;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

final readonly class TrackEventData
{
    public function __construct(
        public int $projectId,
        public AnalyticsEventName $eventName,
        public int $userId = 0,
        public string $sessionId = '',
        public string $url = '',
        public string $referrer = '',
        public string $userAgent = '',
        public string $ip = '',
        public int $productId = 0,
        public int $orderId = 0,
        public float $amount = 0,
        public string $currency = '',
        public int $statusCode = 0,
        public array $properties = [],
        public ?CarbonInterface $occurredAt = null,
    ) {}

    public function occurredAt(): CarbonInterface
    {
        return $this->occurredAt ?? Carbon::now();
    }
}
