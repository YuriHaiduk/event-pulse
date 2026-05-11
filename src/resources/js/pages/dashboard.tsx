import { Head } from '@inertiajs/react';
import { useEchoPublic } from '@laravel/echo-react';
import { useEffect, useState } from 'react';

import { ErrorsByStatusCodeCard } from '@/components/dashboard/errors-by-status-code-card';
import { EventsPerMinuteCard } from '@/components/dashboard/events-per-minute-card';
import { LatestEventsTable } from '@/components/dashboard/latest-events-table';
import { StatsGrid } from '@/components/dashboard/stats-grid';
import { TopEventsCard } from '@/components/dashboard/top-events-card';
import { TopPagesCard } from '@/components/dashboard/top-pages-card';
import { TopProductsCard } from '@/components/dashboard/top-products-card';
import { dashboard } from '@/routes';

import type {
    DashboardPageProps,
    EventsPerMinute,
} from '@/types/dashboard';

type DashboardMetricsUpdatedEvent = {
    projectId: number;
    eventsPerMinute: EventsPerMinute[];
};

export default function Dashboard({
                                      stats,
                                      topEvents,
                                      eventsPerMinute,
                                      topPages,
                                      topProducts,
                                      errorsByStatusCode,
                                      latestEvents,
                                  }: DashboardPageProps) {
    const [liveEventsPerMinute, setLiveEventsPerMinute] =
        useState<EventsPerMinute[]>(eventsPerMinute);

    const { listen } = useEchoPublic<DashboardMetricsUpdatedEvent>(
        'dashboard.project.1',
        '.dashboard.metrics.updated',
        (event) => {
            console.log('Dashboard metrics updated:', event);

            setLiveEventsPerMinute(event.eventsPerMinute);
        },
    );

    useEffect(() => {
        console.log('Starting Echo listener for dashboard.project.1');

        listen();
    }, [listen]);

    return (
        <>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div>
                    <h1 className="text-2xl font-semibold">
                        Analytics Dashboard
                    </h1>

                    <p className="text-sm text-muted-foreground">
                        Data is loaded from ClickHouse events table.
                    </p>
                </div>

                <StatsGrid stats={stats} />

                <div className="grid gap-4 xl:grid-cols-2">
                    <TopEventsCard topEvents={topEvents} />

                    <EventsPerMinuteCard
                        eventsPerMinute={liveEventsPerMinute}
                    />
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <TopPagesCard topPages={topPages} />
                    <TopProductsCard topProducts={topProducts} />
                </div>

                <ErrorsByStatusCodeCard
                    errorsByStatusCode={errorsByStatusCode}
                />

                <LatestEventsTable latestEvents={latestEvents} />
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
