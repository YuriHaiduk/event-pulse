<?php

declare(strict_types=1);

namespace App\Actions\Dashboard;

use App\Services\Analytics\DashboardAnalyticsReader;

final readonly class GetDashboardDataAction
{
    public function __construct(
        private DashboardAnalyticsReader $analyticsReader,
    ) {}

    public function handle(int $projectId): array
    {
        return [
            'stats' => $this->stats($projectId),
            'topEvents' => $this->topEvents($projectId),
            'eventsPerMinute' => $this->eventsPerMinute($projectId),
            'topPages' => $this->topPages($projectId),
            'topProducts' => $this->topProducts($projectId),
            'errorsByStatusCode' => $this->errorsByStatusCode($projectId),
            'latestEvents' => $this->latestEvents($projectId),
        ];
    }

    private function stats(int $projectId): array
    {
        return [
            'eventsToday' => $this->analyticsReader->eventsToday($projectId),
            'activeUsersLastFiveMinutes' => $this->analyticsReader->activeUsersLastFiveMinutes($projectId),
            'registeredUsersToday' => $this->analyticsReader->registeredUsersToday($projectId),
            'loginsToday' => $this->analyticsReader->loginsToday($projectId),
            'pageViewsToday' => $this->analyticsReader->pageViewsToday($projectId),
            'productViewsToday' => $this->analyticsReader->productViewsToday($projectId),
            'ordersToday' => $this->analyticsReader->ordersToday($projectId),
            'revenueToday' => round($this->analyticsReader->revenueToday($projectId), 2),
            'apiErrorsToday' => $this->analyticsReader->apiErrorsToday($projectId),
        ];
    }

    private function topEvents(int $projectId): array
    {
        return $this->analyticsReader
            ->topEventsToday($projectId)
            ->map(fn ($row): array => [
                'eventName' => $row->event_name,
                'total' => (int) $row->total,
            ])
            ->values()
            ->all();
    }

    private function eventsPerMinute(int $projectId): array
    {
        return $this->analyticsReader
            ->eventsPerMinuteLastHour($projectId)
            ->map(fn ($row): array => [
                'minute' => (string) $row->minute,
                'total' => (int) $row->total,
            ])
            ->values()
            ->all();
    }

    private function topPages(int $projectId): array
    {
        return $this->analyticsReader
            ->topPagesToday($projectId)
            ->map(fn ($row): array => [
                'url' => $row->url,
                'views' => (int) $row->views,
            ])
            ->values()
            ->all();
    }

    private function topProducts(int $projectId): array
    {
        return $this->analyticsReader
            ->topProductsToday($projectId)
            ->map(fn ($row): array => [
                'productId' => (int) $row->product_id,
                'views' => (int) $row->views,
            ])
            ->values()
            ->all();
    }

    private function errorsByStatusCode(int $projectId): array
    {
        return $this->analyticsReader
            ->errorsByStatusCodeToday($projectId)
            ->map(fn ($row): array => [
                'statusCode' => (int) $row->status_code,
                'total' => (int) $row->total,
            ])
            ->values()
            ->all();
    }

    private function latestEvents(int $projectId): array
    {
        return $this->analyticsReader
            ->latestEvents($projectId, 20)
            ->map(fn ($event): array => [
                'eventId' => $event->event_id,
                'eventName' => $event->event_name,
                'userId' => (int) $event->user_id,
                'url' => $event->url,
                'amount' => (float) $event->amount,
                'statusCode' => (int) $event->status_code,
                'occurredAt' => (string) $event->occurred_at,
            ])
            ->values()
            ->all();
    }
}
