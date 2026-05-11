<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Dashboard\GetDashboardDataAction;
use Inertia\Inertia;
use Inertia\Response;

final readonly class DashboardController
{
    public function __construct(
        private GetDashboardDataAction $getDashboardData,
    ) {}

    public function index(): Response
    {
        $projectId = 1;

        return Inertia::render('dashboard', $this->getDashboardData->handle($projectId));
    }
}
