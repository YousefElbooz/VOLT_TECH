<?php

namespace App\Listeners;

use App\Events\BadReviewSubmitted;
use App\Models\Notification;

class NotifyAdminBadReview
{
    public function handle(BadReviewSubmitted $event): void
    {
        $review = $event->review;
        $review->load(['user', 'product']);

        $productName = $review->product ? $review->product->name : 'Unknown Product';
        $userName = $review->user ? $review->user->name : 'Anonymous';

        $title = "BAD REVIEW ALERT ({$review->rating}★)";
        $body = "Customer '{$userName}' left a {$review->rating}-star review on '{$productName}': \"{$review->review}\"";

        $data = [
            'review_id' => $review->id,
            'product_id' => $review->product_id,
            'rating' => $review->rating,
        ];

        // Notify super admins, moderators, and head moderators
        Notification::sendToRole('super_admin', 'bad_review', $title, $body, $data);
        Notification::sendToRole('moderator', 'bad_review', $title, $body, $data);
        Notification::sendToRole('head_moderator', 'bad_review', $title, $body, $data);
    }
}
