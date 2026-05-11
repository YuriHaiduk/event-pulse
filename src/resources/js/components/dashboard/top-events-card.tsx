import type { TopEvent } from '@/types/dashboard';

type TopEventsCardProps = {
    topEvents: TopEvent[];
};

export function TopEventsCard({ topEvents }: TopEventsCardProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Top events today</h2>
                <p className="text-sm text-muted-foreground">
                    Most frequent analytics events from ClickHouse.
                </p>
            </div>

            <div className="space-y-2">
                {topEvents.map((event) => (
                    <div
                        key={event.eventName}
                        className="flex items-center justify-between rounded-lg border p-3"
                    >
                        <span className="font-medium">{event.eventName}</span>
                        <span className="text-sm font-semibold">{event.total}</span>
                    </div>
                ))}
            </div>
        </section>
    );
}
