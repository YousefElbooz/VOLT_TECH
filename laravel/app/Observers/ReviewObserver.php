<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\ActivityLog;
use App\Events\BadReviewSubmitted;

class ReviewObserver
{
    public function created(Review $review): void
    {
        $productName = $review->product ? $review->product->name : 'Unknown Product';

        ActivityLog::log('REVIEW_CREATED', "Review ({$review->rating}★) submitted for '{$productName}'.", $review->user_id);

        // Fire bad review event if rating is 3 stars or below
        if ($review->rating <= 3) {
            event(new BadReviewSubmitted($review));
        }
    }

    public function updated(Review $review): void
    {
        ActivityLog::log('REVIEW_UPDATED', "Review #{$review->id} updated to {$review->rating}★.", $review->user_id);
    }

    public function deleted(Review $review): void
    {
        ActivityLog::log('REVIEW_DELETED', "Review #{$review->id} deleted.", auth()->id());
    }
}
