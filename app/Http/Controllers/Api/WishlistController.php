<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WishlistRequest;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function store(WishlistRequest $request)
{
    $wishlist = Wishlist::firstOrCreate([
        'user_id' => $request->user()->id,
        'product_id' => $request->product_id,
    ]);

    return response()->json([
        'message' => 'Product added to wishlist',
        'wishlist' => $wishlist
    ], 201);
}

public function index(Request $request)
{
    $wishlist = Wishlist::with('product.category')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

    return response()->json($wishlist);
}

public function destroy(
    Product $product,
    Request $request
)
{
    Wishlist::where([
        'user_id' => $request->user()->id,
        'product_id' => $product->id
    ])->delete();

    return response()->json([
        'message' => 'Product removed from wishlist'
    ]);
}
}
