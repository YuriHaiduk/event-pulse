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

export type ErrorByStatusCode = {
    statusCode: number;
    total: number;
};

export type LatestEvent = {
    eventId: string;
    eventName: string;
    userId: number;
    url: string;
    amount: number;
    statusCode: number;
    occurredAt: string;
};

export type DashboardPageProps = {
    stats: DashboardStats;
    topEvents: TopEvent[];
    eventsPerMinute: EventsPerMinute[];
    topPages: TopPage[];
    topProducts: TopProduct[];
    errorsByStatusCode: ErrorByStatusCode[];
    latestEvents: LatestEvent[];
};
