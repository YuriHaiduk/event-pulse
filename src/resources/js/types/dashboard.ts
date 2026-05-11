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

export type TopEvent = {
    eventName: string;
    total: number;
};

export type EventsPerMinute = {
    minute: string;
    total: number;
};

export type TopPage = {
    url: string;
    views: number;
};

export type TopProduct = {
    productId: number;
    views: number;
};

export type DashboardPageProps = {
    stats: DashboardStats;
    topEvents: TopEvent[];
    eventsPerMinute: EventsPerMinute[];
    topPages: TopPage[];
    topProducts: TopProduct[];
};
