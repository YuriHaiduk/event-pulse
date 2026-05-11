<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Analytics\TrackEventAction;
use App\Actions\Dashboard\GetDashboardDataAction;
use App\DTO\Analytics\TrackEventData;
use App\Enums\AnalyticsEventName;
use App\Events\DashboardMetricsUpdated;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

final class GenerateAnalyticsEventsCommand extends Command
{
    protected $signature = 'analytics:generate-events
        {--count=1000 : Number of events to generate}
        {--project-id=1 : Project ID}
        {--broadcast : Broadcast dashboard metrics while generating events}
        {--broadcast-every=50 : Broadcast metrics every N generated events}
        {--sleep=0 : Sleep between generated events in milliseconds}';

    protected $description = 'Generate fake analytics events in ClickHouse';

    public function handle(
        TrackEventAction $trackEventAction,
        GetDashboardDataAction $getDashboardData,
    ): int {
        $count = (int) $this->option('count');
        $projectId = (int) $this->option('project-id');

        $shouldBroadcast = (bool) $this->option('broadcast');
        $broadcastEvery = max(1, (int) $this->option('broadcast-every'));
        $sleepMilliseconds = max(0, (int) $this->option('sleep'));

        for ($i = 1; $i <= $count; $i++) {
            $eventName = $this->randomEventName();

            $trackEventAction->handle(
                $this->makeEventData(
                    projectId: $projectId,
                    eventName: $eventName,
                ),
            );

            if ($shouldBroadcast && $i % $broadcastEvery === 0) {
                $this->broadcastDashboardMetrics(
                    projectId: $projectId,
                    getDashboardData: $getDashboardData,
                );

                $this->line("Broadcasted dashboard metrics after {$i} events.");
            }

            if ($sleepMilliseconds > 0) {
                usleep($sleepMilliseconds * 1000);
            }
        }

        if ($shouldBroadcast) {
            $this->broadcastDashboardMetrics(
                projectId: $projectId,
                getDashboardData: $getDashboardData,
            );
        }

        $this->info("Generated {$count} analytics events.");

        return self::SUCCESS;
    }

    private function broadcastDashboardMetrics(
        int $projectId,
        GetDashboardDataAction $getDashboardData,
    ): void {
        $dashboardData = $getDashboardData->handle($projectId);

        broadcast(new DashboardMetricsUpdated(
            projectId: $projectId,
            eventsPerMinute: $dashboardData['eventsPerMinute'],
        ));
    }

    private function randomEventName(): AnalyticsEventName
    {
        return fake()->randomElement(AnalyticsEventName::cases());
    }

    private function makeEventData(
        int $projectId,
        AnalyticsEventName $eventName,
    ): TrackEventData {
        $userId = fake()->boolean(80)
            ? fake()->numberBetween(1, 100)
            : 0;

        $sessionId = 'session-' . fake()->numberBetween(1, 500);

        $occurredAt = fake()->boolean(40)
            ? Carbon::now()->subSeconds(fake()->numberBetween(0, 60 * 60))
            : Carbon::now()->subSeconds(fake()->numberBetween(0, 60 * 60 * 24));

        return match ($eventName) {
            AnalyticsEventName::UserRegistered => new TrackEventData(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                url: '/register',
                referrer: fake()->randomElement(['', 'google.com', 'linkedin.com', 'facebook.com']),
                userAgent: fake()->userAgent(),
                ip: fake()->ipv4(),
                properties: [
                    'registration_method' => fake()->randomElement(['email', 'google']),
                ],
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::UserLoggedIn => new TrackEventData(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                url: '/login',
                referrer: fake()->randomElement(['', '/pricing', '/dashboard']),
                userAgent: fake()->userAgent(),
                ip: fake()->ipv4(),
                properties: [
                    'login_method' => fake()->randomElement(['email', 'google']),
                ],
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::PageViewed => new TrackEventData(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                url: fake()->randomElement([
                    '/',
                    '/pricing',
                    '/dashboard',
                    '/products',
                    '/products/1',
                    '/products/2',
                    '/checkout',
                ]),
                referrer: fake()->randomElement(['', 'google.com', 'linkedin.com', 'facebook.com']),
                userAgent: fake()->userAgent(),
                ip: fake()->ipv4(),
                properties: [
                    'title' => fake()->randomElement([
                        'Home',
                        'Pricing',
                        'Dashboard',
                        'Products',
                        'Checkout',
                    ]),
                ],
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::ProductViewed => $this->makeProductViewedEvent(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::OrderCreated => $this->makeOrderCreatedEvent(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::PaymentCompleted => $this->makePaymentCompletedEvent(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::ButtonClicked => new TrackEventData(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                url: fake()->randomElement(['/pricing', '/dashboard', '/checkout', '/products']),
                referrer: '',
                userAgent: fake()->userAgent(),
                ip: fake()->ipv4(),
                properties: [
                    'button_name' => fake()->randomElement([
                        'Start trial',
                        'Buy now',
                        'Add to cart',
                        'Save changes',
                        'Open dashboard',
                    ]),
                    'button_location' => fake()->randomElement([
                        'hero',
                        'pricing_card',
                        'product_card',
                        'checkout_form',
                    ]),
                ],
                occurredAt: $occurredAt,
            ),

            AnalyticsEventName::ApiError => new TrackEventData(
                projectId: $projectId,
                eventName: $eventName,
                userId: $userId,
                sessionId: $sessionId,
                url: fake()->randomElement([
                    '/api/orders',
                    '/api/payments',
                    '/api/products',
                    '/api/dashboard',
                ]),
                referrer: '',
                userAgent: fake()->userAgent(),
                ip: fake()->ipv4(),
                statusCode: fake()->randomElement([400, 401, 403, 404, 422, 500, 503]),
                properties: [
                    'message' => fake()->randomElement([
                        'Validation failed',
                        'Unauthenticated',
                        'Not found',
                        'Internal Server Error',
                        'Service Unavailable',
                    ]),
                    'endpoint' => fake()->randomElement([
                        '/api/orders',
                        '/api/payments',
                        '/api/products',
                        '/api/dashboard',
                    ]),
                ],
                occurredAt: $occurredAt,
            ),
        };
    }

    private function makeProductViewedEvent(
        int $projectId,
        AnalyticsEventName $eventName,
        int $userId,
        string $sessionId,
        Carbon $occurredAt,
    ): TrackEventData {
        $productId = fake()->numberBetween(1, 20);
        $price = fake()->randomFloat(2, 20, 2000);

        return new TrackEventData(
            projectId: $projectId,
            eventName: $eventName,
            userId: $userId,
            sessionId: $sessionId,
            url: "/products/{$productId}",
            referrer: fake()->randomElement(['', '/products', '/pricing']),
            userAgent: fake()->userAgent(),
            ip: fake()->ipv4(),
            productId: $productId,
            amount: $price,
            currency: 'USD',
            properties: [
                'product_id' => $productId,
                'product_name' => 'Product ' . $productId,
                'category' => fake()->randomElement(['phones', 'laptops', 'accessories', 'software']),
                'price' => $price,
            ],
            occurredAt: $occurredAt,
        );
    }

    private function makeOrderCreatedEvent(
        int $projectId,
        AnalyticsEventName $eventName,
        int $userId,
        string $sessionId,
        Carbon $occurredAt,
    ): TrackEventData {
        $orderId = fake()->numberBetween(1000, 9999);
        $amount = fake()->randomFloat(2, 30, 3000);

        return new TrackEventData(
            projectId: $projectId,
            eventName: $eventName,
            userId: $userId,
            sessionId: $sessionId,
            url: '/checkout',
            referrer: '/products',
            userAgent: fake()->userAgent(),
            ip: fake()->ipv4(),
            orderId: $orderId,
            amount: $amount,
            currency: 'USD',
            properties: [
                'order_id' => $orderId,
                'items_count' => fake()->numberBetween(1, 5),
                'total_amount' => $amount,
                'currency' => 'USD',
            ],
            occurredAt: $occurredAt,
        );
    }

    private function makePaymentCompletedEvent(
        int $projectId,
        AnalyticsEventName $eventName,
        int $userId,
        string $sessionId,
        Carbon $occurredAt,
    ): TrackEventData {
        $orderId = fake()->numberBetween(1000, 9999);
        $amount = fake()->randomFloat(2, 30, 3000);

        return new TrackEventData(
            projectId: $projectId,
            eventName: $eventName,
            userId: $userId,
            sessionId: $sessionId,
            url: '/checkout/success',
            referrer: '/checkout',
            userAgent: fake()->userAgent(),
            ip: fake()->ipv4(),
            orderId: $orderId,
            amount: $amount,
            currency: 'USD',
            properties: [
                'order_id' => $orderId,
                'payment_method' => fake()->randomElement(['card', 'paypal', 'apple_pay']),
                'amount' => $amount,
                'currency' => 'USD',
            ],
            occurredAt: $occurredAt,
        );
    }
}
