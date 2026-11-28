@extends('layouts.customer')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<section class="mb-stack-lg animate-in fade-in slide-in-from-bottom-4 duration-700">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="font-technical-mono text-technical-mono text-secondary uppercase tracking-[0.2em] mb-2 block">RINGKASAN DASHBOARD</span>
            <h2 class="font-display-lg text-display-lg text-primary">Selamat Datang, {{ $user->name }}</h2>
            <p class="font-body-lg text-on-surface-variant mt-2 max-w-2xl">Temukan sparepart berkualitas untuk kendaraan Anda. Pesan sekarang dan dapatkan pengiriman cepat!</p>
        </div>
        <!-- Loyalty Card -->
        <div class="bg-primary-container text-on-primary-container p-6 rounded-lg min-w-[280px] relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 opacity-10 group-hover:scale-110 transition-transform duration-700">
                <span class="material-symbols-outlined text-[120px]">workspace_premium</span>
            </div>
            <div class="relative z-10">
                <p class="font-label-caps text-label-caps opacity-70 mb-1">STATUS MEMBER</p>
                <p class="font-headline-sm text-headline-sm text-on-primary">Member Aktif</p>
                <div class="mt-6 flex items-baseline gap-2">
                    <span class="font-display-lg text-display-lg text-secondary-fixed">{{ $totalOrders * 100 }}</span>
                    <span class="font-label-caps text-label-caps text-on-primary-container">POIN</span>
                </div>
                <div class="mt-4 w-full bg-on-primary-container/20 h-1 rounded-full overflow-hidden">
                    <div class="bg-secondary-fixed w-[{{ min($totalOrders * 25, 100) }}%] h-full"></div>
                </div>
                <p class="text-[10px] font-technical-mono mt-2 opacity-60">{{ $totalOrders }} PESANAN TELAH DIBUAT</p>
            </div>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
    <!-- Recent Orders -->
    <div class="lg:col-span-8 space-y-stack-md">
        <div class="flex items-center justify-between">
            <h3 class="font-headline-sm text-headline-sm text-primary">Pesanan Terbaru</h3>
            <a href="{{ route('orders.index') }}">
                <button class="font-label-caps text-label-caps text-secondary border-b-2 border-secondary/0 hover:border-secondary transition-all">LIHAT SEMUA</button>
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="bg-surface border border-outline-variant/10 rounded-lg p-8 text-center">
                <span class="material-symbols-outlined text-4xl text-outline mb-2">receipt_long</span>
                <p class="text-on-surface-variant">Belum ada pesanan. Mulai belanja sekarang!</p>
                <a href="{{ route('shop') }}" class="inline-block mt-4 bg-primary text-on-primary px-6 py-2 rounded-lg text-sm font-bold">Belanja Sekarang</a>
            </div>
        @else
            <div class="bg-surface border border-outline-variant/10 rounded-lg overflow-hidden">
                <table class="w-full text-left specs-table border-collapse">
                    <thead class="bg-surface-container-low">
                        <tr>
                            <th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">ID PESANAN</th>
                            <th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">PRODUK</th>
                            <th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">TANGGAL</th>
                            <th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="text-body-md">
                        @foreach ($recentOrders as $order)
                            <tr class="group hover:bg-surface-variant/20 transition-colors cursor-pointer" onclick="window.location='{{ route('orders.show', $order) }}'">
                                <td class="px-6 py-5 font-technical-mono">{{ $order->order_number }}</td>
                                <td class="px-6 py-5 font-bold">{{ $order->items->first()->product->name ?? '-' }}</td>
                                <td class="px-6 py-5 opacity-70">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-5 text-right">
                                    <span class="px-3 py-1 text-[11px] font-bold rounded-full border
                                        @if ($order->status === 'completed') bg-green-100 text-green-800 border-green-200
                                        @elseif ($order->status === 'cancelled') bg-red-100 text-red-800 border-red-200
                                        @elseif ($order->status === 'processing') bg-yellow-100 text-yellow-800 border-yellow-200
                                        @else bg-gray-100 text-gray-800 border-gray-200
                                        @endif">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <div class="p-6 bg-surface border border-outline-variant/10 rounded-lg flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-secondary mb-3 text-3xl">shopping_cart</span>
                <p class="font-label-caps text-label-caps text-on-surface-variant">KERANJANG BELANJA</p>
                <p class="font-headline-sm text-headline-sm text-primary mt-1">{{ $cartCount }} <span class="text-sm font-normal opacity-50">ITEM</span></p>
            </div>
            <div class="p-6 bg-surface border border-outline-variant/10 rounded-lg flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-secondary mb-3 text-3xl">inventory_2</span>
                <p class="font-label-caps text-label-caps text-on-surface-variant">TOTAL PESANAN</p>
                <p class="font-headline-sm text-headline-sm text-primary mt-1">{{ $totalOrders }} <span class="text-sm font-normal opacity-50">ORDER</span></p>
            </div>
            <div class="p-6 bg-surface border border-outline-variant/10 rounded-lg flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-secondary mb-3 text-3xl">build</span>
                <p class="font-label-caps text-label-caps text-on-surface-variant">SERVICE BOOKING</p>
                <p class="font-headline-sm text-headline-sm text-primary mt-1">{{ $bookingCount }} <span class="text-sm font-normal opacity-50">BOOKING</span></p>
            </div>
        </div>
    </div>

    <!-- Recommended Products -->
    <div class="lg:col-span-4 space-y-stack-md">
        <div class="flex items-center justify-between">
            <h3 class="font-headline-sm text-headline-sm text-primary">Rekomendasi</h3>
        </div>

        @if ($recommendedProducts->isEmpty())
            <div class="bg-surface border border-outline-variant/10 rounded-lg p-6 text-center">
                <span class="material-symbols-outlined text-3xl text-outline mb-2">eco</span>
                <p class="text-on-surface-variant text-sm">Belum ada produk tersedia.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($recommendedProducts as $product)
                    <div class="bg-surface border border-outline-variant/10 p-4 rounded-lg group cursor-pointer hover:border-secondary/30 transition-all">
                        <a href="{{ route('shop.show', $product) }}">
                            <div class="h-48 bg-surface-container-high mb-4 overflow-hidden relative">
                                <div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" style="background-image: url('{{ $product->image_url ?? 'https://placehold.co/400x300/3d2b1f/ac9181?text=No+Image' }}');"></div>
                            </div>
                        </a>
                        <p class="font-label-caps text-[10px] text-secondary mb-1">{{ $product->category->name ?? 'SPAREPART' }}</p>
                        <a href="{{ route('shop.show', $product) }}">
                            <h4 class="font-headline-sm text-body-lg text-primary leading-tight">{{ $product->name }}</h4>
                        </a>
                        <div class="mt-4 flex items-center justify-between">
                            <p class="font-bold text-secondary text-body-md">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 rounded-full border border-outline-variant/30 flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
