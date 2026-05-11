<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Dashboard\GetDashboardDataAction;
use App\Events\DashboardMetricsUpdated;
use Illuminate\Console\Command;

final class BroadcastDashboardMetricsCommand extends Command
{
    protected $signature = 'dashboard:broadcast-metrics {--project-id=1}';

    protected $description = 'Broadcast dashboard metrics through Soketi';

    public function handle(GetDashboardDataAction $getDashboardData): int
    {
        $projectId = (int) $this->option('project-id');

        $dashboardData = $getDashboardData->handle($projectId);

        broadcast(new DashboardMetricsUpdated(
            projectId: $projectId,
            eventsPerMinute: $dashboardData['eventsPerMinute'],
        ));

        $this->info('Dashboard metrics broadcasted.');

        return self::SUCCESS;
    }
}
