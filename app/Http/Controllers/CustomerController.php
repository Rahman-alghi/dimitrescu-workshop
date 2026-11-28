<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $recentOrders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(3)
            ->get();

        $cartCount = Cart::where('user_id', $user->id)->count();
        $bookingCount = Booking::where('user_id', $user->id)->count();
        $totalOrders = Order::where('user_id', $user->id)->count();

        $recommendedProducts = Product::with('category')
            ->inRandomOrder()
            ->limit(2)
            ->get();

        return view('customer.dashboard', compact(
            'user', 'recentOrders', 'cartCount', 'bookingCount', 'totalOrders', 'recommendedProducts'
        ));
    }
}
