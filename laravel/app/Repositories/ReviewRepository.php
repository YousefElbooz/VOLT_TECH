<?php

namespace App\Repositories;

use App\Models\Review;

class ReviewRepository
{
    public function create(array $data)
    {
        return Review::create($data);
    }

    public function findById(int $id)
    {
        return Review::findOrFail($id);
    }

    public function update(Review $review, array $data)
    {
        $review->update($data);
        return $review;
    }

    public function delete(Review $review)
    {
        return $review->delete();
    }

    public function getBadReviews(int $perPage = 15)
    {
        return Review::with(['user', 'product'])
            ->orderBy('rating', 'asc') // Lowest star ratings first (1, 2, 3 stars)
            ->latest()
            ->paginate($perPage);
    }
}
