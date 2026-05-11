type StatCardProps = {
    title: string;
    value: string | number;
};

export function StatCard({ title, value }: StatCardProps) {
    return (
        <div className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="text-sm text-muted-foreground">{title}</div>
            <div className="mt-2 text-2xl font-semibold">{value}</div>
        </div>
    );
}
