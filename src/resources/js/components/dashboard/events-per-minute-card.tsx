import type { EventsPerMinute } from '@/types/dashboard';

type EventsPerMinuteCardProps = {
    eventsPerMinute: EventsPerMinute[];
};

export function EventsPerMinuteCard({ eventsPerMinute }: EventsPerMinuteCardProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Events per minute</h2>
                <p className="text-sm text-muted-foreground">
                    Event volume during the last hour.
                </p>
            </div>

            <div className="space-y-2">
                {eventsPerMinute.map((row) => (
                    <div
                        key={row.minute}
                        className="flex items-center justify-between rounded-lg border p-3"
                    >
                        <span className="text-sm">{row.minute}</span>
                        <span className="text-sm font-semibold">{row.total}</span>
                    </div>
                ))}
            </div>
        </section>
    );
}
