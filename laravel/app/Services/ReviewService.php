<?php

namespace App\Services;

use App\Repositories\ReviewRepository;
use App\Repositories\ProductRepository;
use App\Models\ActivityLog;

class ReviewService
{
    protected $reviewRepository;
    protected $productRepository;

    public function __construct(ReviewRepository $reviewRepository, ProductRepository $productRepository)
    {
        $this->reviewRepository = $reviewRepository;
        $this->productRepository = $productRepository;
    }

    public function createReview(int $productId, array $data, int $userId)
    {
        $product = $this->productRepository->findById($productId);

        $review = $this->reviewRepository->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'rating' => $data['rating'],
            'review' => $data['review'],
        ]);

        ActivityLog::log('REVIEW_ADDED', "Review added for product '{$product->name}'.");

        return $review;
    }

    public function updateReview(int $reviewId, array $data)
    {
        $review = $this->reviewRepository->findById($reviewId);
        $updatedReview = $this->reviewRepository->update($review, [
            'rating' => $data['rating'],
            'review' => $data['review'],
        ]);

        ActivityLog::log('REVIEW_UPDATED', "Updated review #{$reviewId}.");

        return $updatedReview;
    }

    public function deleteReview(int $reviewId)
    {
        $review = $this->reviewRepository->findById($reviewId);
        $this->reviewRepository->delete($review);

        ActivityLog::log('REVIEW_DELETED', "Deleted review #{$reviewId}.");

        return true;
    }
}
