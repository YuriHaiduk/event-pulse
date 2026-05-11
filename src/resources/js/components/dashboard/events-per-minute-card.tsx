import type { EventsPerMinute } from '@/types/dashboard';
import {
    CartesianGrid,
    Line,
    LineChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';

type EventsPerMinuteCardProps = {
    eventsPerMinute: EventsPerMinute[];
};

export function EventsPerMinuteCard({
                                        eventsPerMinute,
                                    }: EventsPerMinuteCardProps) {
    const chartData = eventsPerMinute.map((row) => ({
        minute: formatMinuteLabel(row.minute),
        total: row.total,
    }));

    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Events per minute</h2>
                <p className="text-sm text-muted-foreground">
                    Event volume during the last hour.
                </p>
            </div>

            {chartData.length === 0 ? (
                <div className="rounded-lg border p-3 text-sm text-muted-foreground">
                    No events during the last hour.
                </div>
            ) : (
                <div className="h-80">
                    <ResponsiveContainer width="100%" height="100%">
                        <LineChart data={chartData}>
                            <CartesianGrid strokeDasharray="3 3" />

                            <XAxis
                                dataKey="minute"
                                tick={{ fontSize: 12 }}
                                minTickGap={24}
                            />

                            <YAxis
                                tick={{ fontSize: 12 }}
                                allowDecimals={false}
                            />

                            <Tooltip />

                            <Line
                                type="monotone"
                                dataKey="total"
                                strokeWidth={2}
                                dot={false}
                            />
                        </LineChart>
                    </ResponsiveContainer>
                </div>
            )}
        </section>
    );
}

function formatMinuteLabel(value: string) {
    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
    });
}
