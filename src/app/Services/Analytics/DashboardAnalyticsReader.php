<?php

declare(strict_types=1);

namespace App\Services\Analytics;

use App\Enums\AnalyticsEventName;
use App\Models\ClickHouse\Event;
use Illuminate\Support\Collection;

final readonly class DashboardAnalyticsReader
{
    public function eventsToday(int $projectId): int
    {
        return Event::query()
            ->where('project_id', $projectId)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->count();
    }

    public function activeUsersLastFiveMinutes(int $projectId): int
    {
        $result = Event::query()
            ->selectRaw('uniqExact(user_id) as total')
            ->where('project_id', $projectId)
            ->where('user_id', '!=', 0)
            ->where('occurred_at', '>=', now()->subMinutes(5)->format('Y-m-d H:i:s'))
            ->first();

        return (int) ($result?->total ?? 0);
    }

    public function registeredUsersToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::UserRegistered,
        );
    }

    public function loginsToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::UserLoggedIn,
        );
    }

    public function pageViewsToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::PageViewed,
        );
    }

    public function productViewsToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::ProductViewed,
        );
    }

    public function ordersToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::OrderCreated,
        );
    }

    public function apiErrorsToday(int $projectId): int
    {
        return $this->countTodayByEventName(
            projectId: $projectId,
            eventName: AnalyticsEventName::ApiError,
        );
    }

    public function revenueToday(int $projectId): float
    {
        $result = Event::query()
            ->selectRaw('sum(amount) as total')
            ->where('project_id', $projectId)
            ->where('event_name', AnalyticsEventName::PaymentCompleted->value)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->first();

        return (float) ($result?->total ?? 0);
    }

    public function topEventsToday(int $projectId, int $limit = 10): Collection
    {
        return Event::query()
            ->selectRaw('event_name, count() as total')
            ->where('project_id', $projectId)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->groupBy('event_name')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    public function eventsPerMinuteLastHour(int $projectId): Collection
    {
        return Event::query()
            ->selectRaw('toStartOfMinute(occurred_at) as minute, count() as total')
            ->where('project_id', $projectId)
            ->where('occurred_at', '>=', now()->subHour()->format('Y-m-d H:i:s'))
            ->groupByRaw('minute')
            ->orderBy('minute')
            ->get();
    }

    public function topPagesToday(int $projectId, int $limit = 10): Collection
    {
        return Event::query()
            ->selectRaw('url, count() as views')
            ->where('project_id', $projectId)
            ->where('event_name', AnalyticsEventName::PageViewed->value)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->groupBy('url')
            ->orderByDesc('views')
            ->limit($limit)
            ->get();
    }

    public function topProductsToday(int $projectId, int $limit = 10): Collection
    {
        return Event::query()
            ->selectRaw('product_id, count() as views')
            ->where('project_id', $projectId)
            ->where('event_name', AnalyticsEventName::ProductViewed->value)
            ->where('product_id', '!=', 0)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->groupBy('product_id')
            ->orderByDesc('views')
            ->limit($limit)
            ->get();
    }

    public function errorsByStatusCodeToday(int $projectId): Collection
    {
        return Event::query()
            ->selectRaw('status_code, count() as total')
            ->where('project_id', $projectId)
            ->where('event_name', AnalyticsEventName::ApiError->value)
            ->where('status_code', '!=', 0)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->groupBy('status_code')
            ->orderByDesc('total')
            ->get();
    }

    public function latestEvents(int $projectId, int $limit = 20): Collection
    {
        return Event::query()
            ->where('project_id', $projectId)
            ->orderByDesc('occurred_at')
            ->limit($limit)
            ->get();
    }

    private function countTodayByEventName(int $projectId, AnalyticsEventName $eventName): int
    {
        return Event::query()
            ->where('project_id', $projectId)
            ->where('event_name', $eventName->value)
            ->where('occurred_at', '>=', now()->startOfDay()->format('Y-m-d H:i:s'))
            ->count();
    }
}
