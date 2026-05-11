<?php

declare(strict_types=1);

namespace App\Enums;

enum AnalyticsEventName: string
{
    case UserRegistered = 'user_registered';
    case UserLoggedIn = 'user_logged_in';
    case PageViewed = 'page_viewed';
    case ProductViewed = 'product_viewed';
    case OrderCreated = 'order_created';
    case PaymentCompleted = 'payment_completed';
    case ButtonClicked = 'button_clicked';
    case ApiError = 'api_error';
}
