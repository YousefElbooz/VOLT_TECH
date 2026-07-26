<?php

namespace App\Http\Controllers;

use App\Services\ReviewService;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;
use App\Models\Review;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function store(StoreReviewRequest $request, $productId)
    {
        $this->reviewService->createReview((int) $productId, $request->validated(), auth()->id());
        return redirect()->back()->with('success', 'YOUR REVIEW & RATING HAS BEEN SUBMITTED!');
    }

    public function update(UpdateReviewRequest $request, $id)
    {
        $review = Review::findOrFail($id);
        $this->authorize('update', $review);

        $this->reviewService->updateReview($review->id, $request->validated());
        return redirect()->back()->with('success', 'YOUR REVIEW HAS BEEN UPDATED SUCCESSFULLY!');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $this->authorize('delete', $review);

        $this->reviewService->deleteReview($review->id);
        return redirect()->back()->with('success', 'REVIEW DELETED SUCCESSFULLY.');
    }
}
