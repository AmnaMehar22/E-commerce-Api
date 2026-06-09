<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(ProductImageRequest $request, Product $product)
    {
        $path = $request->file('image')
            ->store('products', 'public');

        $image = ProductImage::create([
            'product_id' => $product->id,
            'image' => $path,
        ]);

        return response()->json([
            'message' => 'Image uploaded successfully',
            'image' => $image,
        ], 201);
    }

    public function index(Product $product)
    {
        return response()->json(
            $product->images
        );
    }

    public function destroy(ProductImage $productImage)
    {
        Storage::disk('public')
            ->delete($productImage->image);

        $productImage->delete();

        return response()->json([
            'message' => 'Image deleted successfully'
        ]);
    }
}
