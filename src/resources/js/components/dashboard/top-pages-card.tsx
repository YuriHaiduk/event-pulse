import type { TopPage } from '@/types/dashboard';

type TopPagesCardProps = {
    topPages: TopPage[];
};

export function TopPagesCard({ topPages }: TopPagesCardProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Top pages today</h2>
                <p className="text-sm text-muted-foreground">
                    Most viewed pages based on page_viewed events.
                </p>
            </div>

            <div className="space-y-2">
                {topPages.map((page) => (
                    <div
                        key={page.url}
                        className="flex items-center justify-between gap-4 rounded-lg border p-3"
                    >
                        <span className="truncate text-sm font-medium">{page.url}</span>
                        <span className="shrink-0 text-sm font-semibold">{page.views}</span>
                    </div>
                ))}
            </div>
        </section>
    );
}
