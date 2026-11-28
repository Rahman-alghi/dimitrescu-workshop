<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OwnerVerification;
use App\Models\PartnerGarage;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $activeCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $stockOut = Product::where('stock', '<=', 0)->count();
        $inventoryHealth = $totalProducts > 0 ? round((($totalProducts - $stockOut) / $totalProducts) * 100) : 0;

        $stats = [
            'products' => $totalProducts,
            'categories' => Category::count(),
            'customers' => $activeCustomers,
            'pending_verifications' => OwnerVerification::where('status', 'pending')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'partner_garages' => PartnerGarage::count(),
            'total_revenue' => $totalRevenue,
            'inventory_health' => $inventoryHealth,
            'stock_out' => $stockOut,
        ];

        $garages = PartnerGarage::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'garages'));
    }

    // ===== PRODUCT CRUD =====
    public function products()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = Category::all();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validated['name'] !== $product->name) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        }

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->has('remove_image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = null;
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroyProduct(Product $product)
    {
        $activeOrders = \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn($q) => $q->whereIn('status', ['pending', 'processing']))
            ->exists();

        if ($activeOrders) {
            return back()->with('error', 'Produk tidak bisa dihapus karena masih ada di pesanan aktif.');
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // ===== CATEGORY CRUD =====
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        return redirect()->route('admin.categories')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('admin.categories')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk.');
        }
        $category->delete();
        return redirect()->route('admin.categories')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // ===== USER MANAGEMENT =====
    public function users()
    {
        $users = User::latest()->paginate(15);
        $activeAdmins = User::where('role', 'admin')->count();
        $systemOwners = User::where('role', 'owner')->count();
        $pendingInvitations = OwnerVerification::where('status', 'pending')->count();

        return view('admin.users.index', compact('users', 'activeAdmins', 'systemOwners', 'pendingInvitations'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,owner',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        if ($validated['role'] === 'owner') {
            $validated['is_verified'] = false;
        } else {
            $validated['is_verified'] = true;
        }

        $user = User::create($validated);

        if ($validated['role'] === 'owner') {
            OwnerVerification::create([
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:customer,admin,owner',
        ]);

        if ($validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $oldRole = $user->role;
        $user->update($validated);

        if ($validated['role'] === 'owner' && $oldRole !== 'owner') {
            $user->update(['is_verified' => false]);

            OwnerVerification::create([
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('admin.users')
            ->with('success', 'User berhasil dihapus.');
    }

    // ===== OWNER VERIFICATIONS =====
    public function verifications()
    {
        $verifications = OwnerVerification::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $history = OwnerVerification::with(['user', 'verifier'])
            ->where('status', '!=', 'pending')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.verifications.index', compact('verifications', 'history'));
    }

    public function verifyOwner(OwnerVerification $verification)
    {
        if ($verification->status !== 'pending') {
            return back()->with('error', 'Verifikasi sudah diproses.');
        }

        $verification->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
        ]);

        $verification->user->update([
            'is_verified' => true,
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Owner berhasil diverifikasi.');
    }

    public function rejectOwner(OwnerVerification $verification)
    {
        if ($verification->status !== 'pending') {
            return back()->with('error', 'Verifikasi sudah diproses.');
        }

        $verification->update([
            'status' => 'rejected',
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Verifikasi owner ditolak.');
    }

    // ===== ORDER MANAGEMENT =====
    public function orders()
    {
        $orders = Order::with('user', 'items.product')
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        DB::transaction(function () use ($request, $order) {
            $data = ['status' => $request->status];

            if ($request->status === 'processing' && !$order->shipped_at) {
                $data['shipped_at'] = now();
            }

            if ($request->status === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->update($data);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function updateShipping(Request $request, Order $order)
    {
        $request->validate([
            'courier' => 'required|string|max:100',
            'tracking_number' => 'required|string|max:100',
        ]);

        $order->update([
            'courier' => $request->courier,
            'tracking_number' => $request->tracking_number,
        ]);

        return back()->with('success', 'Info pengiriman diperbarui.');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed',
            'payment_method' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request, $order) {
            if ($request->payment_status === 'failed' && $order->payment_status !== 'failed') {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'payment_status' => $request->payment_status,
                'payment_method' => $request->payment_method,
            ]);
        });

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    // ===== REPORTS =====
    public function laporan(Request $request)
    {
        $period = $request->period ?? 'monthly';
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $baseQuery = Order::where('status', 'completed');

        if ($startDate && $endDate) {
            $baseQuery->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
        }

        switch ($period) {
            case 'daily':
                $groupColumn = "DATE(created_at)";
                break;
            case 'weekly':
                $groupColumn = "YEARWEEK(created_at, 1)";
                break;
            case 'yearly':
                $groupColumn = "YEAR(created_at)";
                break;
            default: // monthly
                $groupColumn = "DATE_FORMAT(created_at, '%Y-%m')";
                break;
        }

        $totalRevenue = $baseQuery->sum('total');
        $totalOrders = $baseQuery->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $completedOrderIds = (clone $baseQuery)->pluck('id');

        $revenueData = (clone $baseQuery)
            ->selectRaw("{$groupColumn} as period, SUM(total) as revenue, COUNT(*) as orders_count")
            ->groupBy('period')
            ->orderBy('period')
            ->get()
            ->map(function ($item) use ($period) {
                return [
                    'label' => match ($period) {
                        'daily' => Carbon::parse($item->period)->format('D, d M'),
                        'weekly' => 'Week ' . substr($item->period, -2) . ', ' . substr($item->period, 0, 4),
                        'yearly' => (string) $item->period,
                        default => Carbon::createFromFormat('Y-m', $item->period)->format('M Y'),
                    },
                    'revenue' => (int) $item->revenue,
                    'orders' => $item->orders_count,
                ];
            });

        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(price * quantity) as total_revenue')
            ->whereIn('order_id', $completedOrderIds)
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->with('product')
            ->limit(5)
            ->get();

        $paymentMethodStats = (clone $baseQuery)
            ->selectRaw('payment_method, COUNT(*) as total, SUM(total) as revenue')
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();

        $sentReports = Report::with('sender')
            ->latest()
            ->limit(20)
            ->get();

        $recentOrders = Order::with('user')
            ->where('status', 'completed')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.laporan.index', compact(
            'totalRevenue', 'totalOrders', 'avgOrderValue',
            'revenueData', 'topProducts', 'paymentMethodStats',
            'period', 'startDate', 'endDate', 'sentReports',
            'recentOrders'
        ));
    }

    public function sendReport(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:daily,weekly,monthly,yearly',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $period = $validated['period'] ?? 'monthly';
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $baseQuery = Order::where('status', 'completed');

        if ($startDate && $endDate) {
            $baseQuery->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
        }

        $totalRevenue = $baseQuery->sum('total');
        $totalOrders = $baseQuery->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $completedOrderIds = (clone $baseQuery)->pluck('id');
        $revenueData = \Illuminate\Support\Facades\DB::table('orders')
            ->where('status', 'completed')
            ->when($startDate && $endDate, fn($q) => $q->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']))
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'date' => $item->date,
                'revenue' => (int) $item->revenue,
                'orders'  => $item->orders,
            ]);

        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(price * quantity) as total_revenue')
            ->whereIn('order_id', $completedOrderIds)
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->with('product')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'product' => $item->product->name ?? '-',
                'qty'     => $item->total_qty,
                'revenue' => (int) $item->total_revenue,
            ]);

        $paymentMethodStats = (clone $baseQuery)
            ->selectRaw('payment_method, COUNT(*) as total, SUM(total) as revenue')
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get()
            ->map(fn($item) => [
                'method'  => $item->payment_method ?? '-',
                'total'   => $item->total,
                'revenue' => (int) $item->revenue,
            ]);

        Report::create([
            'sent_by'             => auth()->id(),
            'period'              => $period,
            'start_date'          => $startDate,
            'end_date'            => $endDate,
            'total_revenue'       => $totalRevenue,
            'total_orders'        => $totalOrders,
            'avg_order_value'     => $avgOrderValue,
            'revenue_data'        => $revenueData,
            'payment_method_stats' => $paymentMethodStats,
            'top_products'        => $topProducts,
            'notes'               => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.laporan', ['period' => $period, 'start_date' => $startDate, 'end_date' => $endDate])
            ->with('success', 'Report sent to owner successfully.');
    }

    // ===== BOOKINGS (read-only) =====
    public function bookings()
    {
        $bookings = Booking::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }
}
