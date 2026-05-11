export type DashboardStats = {
    eventsToday: number;
    activeUsersLastFiveMinutes: number;
    registeredUsersToday: number;
    loginsToday: number;
    pageViewsToday: number;
    productViewsToday: number;
    ordersToday: number;
    revenueToday: number;
    apiErrorsToday: number;
};

export type DashboardPageProps = {
    stats: DashboardStats;
};
