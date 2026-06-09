<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request)
    {
        $review = Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return response()->json([
            'message' => 'Review added successfully',
            'review' => $review
        ], 201);
    }

    public function productReviews(Product $product)
    {
        return response()->json(
            $product->reviews()
                ->with('user')
                ->latest()
                ->get()
        );
    }

    public function update(
        ReviewRequest $request,
        Review $review
    )
    {
        if ($review->user_id !== $request->user()->id) {

            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $review->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review
        ]);
    }

    public function destroy(
        Review $review,
        Request $request
    )
    {
        if ($review->user_id !== $request->user()->id) {

            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $review->delete();

        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }
}
