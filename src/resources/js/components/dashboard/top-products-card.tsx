import type { TopProduct } from '@/types/dashboard';

type TopProductsCardProps = {
    topProducts: TopProduct[];
};

export function TopProductsCard({ topProducts }: TopProductsCardProps) {
    return (
        <section className="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="mb-4">
                <h2 className="text-lg font-semibold">Top products today</h2>
                <p className="text-sm text-muted-foreground">
                    Most viewed products based on product_viewed events.
                </p>
            </div>

            <div className="space-y-2">
                {topProducts.map((product) => (
                    <div
                        key={product.productId}
                        className="flex items-center justify-between gap-4 rounded-lg border p-3"
                    >
                        <span className="text-sm font-medium">
                            Product #{product.productId}
                        </span>
                        <span className="shrink-0 text-sm font-semibold">
                            {product.views} views
                        </span>
                    </div>
                ))}
            </div>
        </section>
    );
}
