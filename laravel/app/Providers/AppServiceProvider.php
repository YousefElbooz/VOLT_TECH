<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;
use App\Observers\ProductObserver;
use App\Observers\OrderObserver;
use App\Observers\ReviewObserver;
use App\Events\BadReviewSubmitted;
use App\Events\OrderStatusChanged;
use App\Events\CancellationRequested;
use App\Listeners\NotifyAdminBadReview;
use App\Listeners\NotifyOrderStatusChange;
use App\Listeners\NotifyCancellationRequest;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Implicitly grant 'super_admin' role all permissions
        Gate::before(function ($user, $ability) {
            return ($user->hasRole('super_admin') || $user->hasRole('admin') || (int) $user->role === 1) ? true : null;
        });

        // Register Model Observers
        Product::observe(ProductObserver::class);
        Order::observe(OrderObserver::class);
        Review::observe(ReviewObserver::class);

        // Register Event → Listener mappings
        Event::listen(BadReviewSubmitted::class, NotifyAdminBadReview::class);
        Event::listen(OrderStatusChanged::class, NotifyOrderStatusChange::class);
        Event::listen(CancellationRequested::class, NotifyCancellationRequest::class);
    }
}
