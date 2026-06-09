<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout(CheckoutRequest $request)
    {
        $user = $request->user();

        $cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 400);
        }

        foreach ($cart->items as $item) {

            if ($item->quantity > $item->product->stock) {

                return response()->json([
                    'message' => $item->product->name .
                        ' does not have enough stock'
                ], 400);
            }
        }

        DB::beginTransaction();

        try {

            $totalAmount = 0;

            foreach ($cart->items as $item) {

                $price = $item->product->sale_price
                    ?? $item->product->price;

                $totalAmount += $price * $item->quantity;
            }

                $discountAmount = 0;

            if ($request->coupon_code) {
                $coupon = Coupon::where(
                    'code',
                    $request->coupon_code
                    )->first();

            if (!$coupon) {
                return response()->json([
                    'message' => 'Invalid coupon code'
                ], 400);
            }

             if (!$coupon->status) {
                return response()->json([
                    'message' => 'Coupon is inactive'
                ], 400);
            }

    if ($coupon->expiry_date < now()->toDateString()) {

        return response()->json([
            'message' => 'Coupon has expired'
        ], 400);
    }

    $discountAmount =
        ($totalAmount * $coupon->discount) / 100;

    $totalAmount -= $discountAmount;
}

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
            ]);

            foreach ($cart->items as $item) {

                $price = $item->product->sale_price
                    ?? $item->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $price,
                ]);

                $item->product->decrement(
                    'stock',
                    $item->quantity
                );
            }

            $cart->items()->delete();

            DB::commit();

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => $order,
                'discount' => $discountAmount,
                'final_total' => $totalAmount,
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Checkout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $orders = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    public function show(Order $order, Request $request)
    {
        if ($order->user_id !== $request->user()->id) {

            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json(
            $order->load('items.product')
        );
    }

    public function adminIndex()
{
    $orders = Order::with([
        'user',
        'items.product'
    ])->latest()->get();

    return response()->json($orders);
}

public function adminShow(Order $order)
{
    return response()->json(
        $order->load([
            'user',
            'items.product'
        ])
    );
}

public function updateStatus(
    UpdateOrderStatusRequest $request,
    Order $order
)
{
    $order->update([
        'order_status' => $request->order_status
    ]);

    return response()->json([
        'message' => 'Order status updated successfully',
        'order' => $order
    ]);
}


}
