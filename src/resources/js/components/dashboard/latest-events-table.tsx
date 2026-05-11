import type { LatestEvent } from '@/types/dashboard';

type LatestEventsTableProps = {
    latestEvents: LatestEvent[];
};

export function LatestEventsTable({ latestEvents }: LatestEventsTableProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Latest events</h2>
                <p className="text-sm text-muted-foreground">
                    Most recent analytics events from ClickHouse.
                </p>
            </div>

            <div className="overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                    <tr className="border-b text-left">
                        <th className="p-3">Event</th>
                        <th className="p-3">User</th>
                        <th className="p-3">URL</th>
                        <th className="p-3">Amount</th>
                        <th className="p-3">Status</th>
                        <th className="p-3">Occurred at</th>
                    </tr>
                    </thead>

                    <tbody>
                    {latestEvents.map((event) => (
                        <tr key={event.eventId} className="border-b">
                            <td className="p-3 font-medium">{event.eventName}</td>
                            <td className="p-3">
                                {event.userId === 0 ? 'Guest' : event.userId}
                            </td>
                            <td className="p-3">{event.url}</td>
                            <td className="p-3">
                                {event.amount > 0 ? `$${event.amount}` : '-'}
                            </td>
                            <td className="p-3">
                                {event.statusCode > 0 ? event.statusCode : '-'}
                            </td>
                            <td className="p-3">{event.occurredAt}</td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </section>
    );
}
