import { Head } from '@inertiajs/react';
import { StatsGrid } from '@/components/dashboard/stats-grid';
import { dashboard } from '@/routes';
import type { DashboardPageProps } from '@/types/dashboard';

export default function Dashboard({ stats }: DashboardPageProps) {
    return (
        <>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Analytics Dashboard</h1>
                    <p className="text-sm text-muted-foreground">
                        Data is loaded from ClickHouse events table.
                    </p>
                </div>

                <StatsGrid stats={stats} />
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
