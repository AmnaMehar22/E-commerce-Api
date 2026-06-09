<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([

            'total_users' => User::count(),

            'total_products' => Product::count(),

            'total_categories' => Category::count(),

            'total_orders' => Order::count(),

            'pending_orders' => Order::where(
                'order_status',
                'pending'
            )->count(),

            'processing_orders' => Order::where(
                'order_status',
                'processing'
            )->count(),

            'delivered_orders' => Order::where(
                'order_status',
                'delivered'
            )->count(),

            'total_revenue' => Order::sum('total_amount'),

        ]);
    }
}
