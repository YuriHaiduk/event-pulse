import type { ErrorByStatusCode } from '@/types/dashboard';

type ErrorsByStatusCodeCardProps = {
    errorsByStatusCode: ErrorByStatusCode[];
};

export function ErrorsByStatusCodeCard({
                                           errorsByStatusCode,
                                       }: ErrorsByStatusCodeCardProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Errors by status code</h2>
                <p className="text-sm text-muted-foreground">
                    API errors grouped by HTTP status code.
                </p>
            </div>

            <div className="space-y-2">
                {errorsByStatusCode.map((error) => (
                    <div
                        key={error.statusCode}
                        className="flex items-center justify-between gap-4 rounded-lg border p-3"
                    >
                        <span className="text-sm font-medium">
                            Status {error.statusCode}
                        </span>
                        <span className="shrink-0 text-sm font-semibold">
                            {error.total}
                        </span>
                    </div>
                ))}
            </div>
        </section>
    );
}
