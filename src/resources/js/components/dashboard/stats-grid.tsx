import { StatCard } from '@/components/dashboard/stat-card';
import type { DashboardStats } from '@/types/dashboard';

type StatsGridProps = {
    stats: DashboardStats;
};

export function StatsGrid({ stats }: StatsGridProps) {
    return (
        <div className="grid gap-4 md:grid-cols-3 xl:grid-cols-5">
            <StatCard title="Events today" value={stats.eventsToday} />
            <StatCard title="Active users / 5 min" value={stats.activeUsersLastFiveMinutes} />
            <StatCard title="Registered today" value={stats.registeredUsersToday} />
            <StatCard title="Logins today" value={stats.loginsToday} />
            <StatCard title="Page views" value={stats.pageViewsToday} />
            <StatCard title="Product views" value={stats.productViewsToday} />
            <StatCard title="Orders today" value={stats.ordersToday} />
            <StatCard title="Revenue today" value={`$${stats.revenueToday}`} />
            <StatCard title="API errors" value={stats.apiErrorsToday} />
        </div>
    );
}
