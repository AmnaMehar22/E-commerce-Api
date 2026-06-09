<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        return response()->json(
            Coupon::latest()->get()
        );
    }

    public function store(CouponRequest $request)
    {
        $coupon = Coupon::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Coupon created successfully',
            'coupon' => $coupon
        ], 201);
    }

    public function update(
        CouponRequest $request,
        Coupon $coupon
    )
    {
        $coupon->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Coupon updated successfully',
            'coupon' => $coupon
        ]);
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully'
        ]);
    }
}
