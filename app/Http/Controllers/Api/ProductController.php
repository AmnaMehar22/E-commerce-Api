<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::with('category')->latest()->get()
        );
    }

    public function show(Product $product)
    {
        return response()->json(
            $product->load('category')
        );
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }
}
