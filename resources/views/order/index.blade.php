@extends('layouts.customer')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="hidden md:block mb-stack-md">
    <p class="font-label-caps text-[10px] text-on-surface-variant/60 uppercase tracking-widest">Dashboard / Buku Besar</p>
    <h2 class="font-headline-sm text-headline-sm text-primary mt-1">Riwayat Transaksi</h2>
</div>

<div class="md:hidden mb-stack-md">
    <h2 class="font-headline-sm text-headline-sm text-primary">Riwayat Transaksi</h2>
</div>

<!-- Account Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-md">
    <div class="col-span-1 md:col-span-2 bg-surface-container-low border border-outline-variant/10 p-6 rounded-lg relative overflow-hidden">
        <div class="relative z-10">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest mb-1">Total Belanja</p>
            <h3 class="font-display-lg text-display-lg text-primary">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
            <div class="mt-4 flex items-center space-x-2">
                <span class="text-secondary font-bold">{{ $orders->total() }} transaksi</span>
                <span class="text-on-surface-variant/60 text-sm">sejak bergabung</span>
            </div>
        </div>
        <div class="absolute right-[-20px] bottom-[-20px] opacity-5">
            <span class="material-symbols-outlined text-[160px]">account_balance_wallet</span>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant/10 p-6 rounded-lg">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest mb-1">Pesanan Aktif</p>
        <h3 class="font-headline-md text-headline-md text-secondary">{{ str_pad($pendingCount, 2, '0', STR_PAD_LEFT) }}</h3>
        <p class="text-xs text-on-surface-variant mt-4 font-technical-mono">MENUNGGU PROSES</p>
    </div>
    <div class="bg-surface-container-low border border-outline-variant/10 p-6 rounded-lg flex flex-col justify-between">
        <div>
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest mb-1">Status Member</p>
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-secondary"></div>
                <span class="font-bold text-primary">Member Aktif</span>
            </div>
        </div>
        <a href="{{ route('shop') }}">
            <button class="text-secondary text-sm font-bold flex items-center space-x-1 hover:underline mt-4">
                <span>Belanja Lagi</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </button>
        </a>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('orders.index') }}">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-highest/30 p-4 rounded-lg border border-outline-variant/10 mb-stack-md">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('orders.index') }}">
                <button type="button" class="px-4 py-2 text-sm font-bold rounded transition-colors {{ !request('status') ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Semua Transaksi</button>
            </a>
            <a href="{{ route('orders.index', ['status' => 'completed', 'search' => request('search')]) }}">
                <button type="button" class="px-4 py-2 text-sm font-bold rounded transition-colors {{ request('status') === 'completed' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Lunas</button>
            </a>
            <a href="{{ route('orders.index', ['status' => 'pending', 'search' => request('search')]) }}">
                <button type="button" class="px-4 py-2 text-sm font-bold rounded transition-colors {{ request('status') === 'pending' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Menunggu</button>
            </a>
            <a href="{{ route('orders.index', ['status' => 'processing', 'search' => request('search')]) }}">
                <button type="button" class="px-4 py-2 text-sm font-bold rounded transition-colors {{ request('status') === 'processing' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Diproses</button>
            </a>
        </div>
        <div class="relative w-full md:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 text-sm">search</span>
            <input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-transparent border-b border-on-surface/20 focus:border-secondary outline-none font-technical-mono text-xs tracking-widest" placeholder="CARI NO. PESANAN..." type="text">
        </div>
    </div>
</form>

@if ($orders->isEmpty())
    <div class="bg-surface-container-lowest border border-outline-variant/20 rounded-lg p-12 text-center">
        <span class="material-symbols-outlined text-6xl text-outline mb-4">receipt_long</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Belum Ada Transaksi</h3>
        <p class="text-on-surface-variant mb-6">Mulai belanja sparepart pertama Anda sekarang!</p>
        <a href="{{ route('shop') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-bold text-sm">Belanja Sekarang</a>
    </div>
@else
    <!-- Transaction Table -->
    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant/20 rounded-lg shadow-sm">
        <table class="w-full border-collapse">
            <thead class="bg-surface-container-low">
                <tr>
                    <th class="text-left px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Detail Pesanan</th>
                    <th class="text-left px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Tanggal Pesan</th>
                    <th class="text-left px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Status Pembayaran</th>
                    <th class="text-center px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Pengiriman</th>
                    <th class="text-right px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Jumlah</th>
                    <th class="text-center px-6 py-4 font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/30 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                @foreach ($orders as $order)
                    <tr class="hover:bg-surface-container/30 transition-colors group">
                        <td class="px-6 py-6">
                            <a href="{{ route('orders.show', $order) }}" class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-surface-container-low border border-outline-variant/20 flex items-center justify-center rounded">
                                    <span class="material-symbols-outlined text-secondary">inventory_2</span>
                                </div>
                                <div>
                                    <p class="font-technical-mono text-xs text-secondary font-bold">{{ $order->order_number }}</p>
                                    <p class="font-headline-sm text-base text-primary">{{ $order->items->first()->product->name ?? '-' }}</p>
                                </div>
                            </a>
                        </td>
                        <td class="px-6 py-6 font-technical-mono text-sm text-on-surface-variant">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-6">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest
                                @if ($order->status === 'completed') bg-green-100 text-green-800
                                @elseif ($order->status === 'cancelled') bg-red-100 text-red-800
                                @elseif ($order->status === 'processing') bg-amber-100 text-amber-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                @if ($order->status === 'pending') Menunggu Pembayaran
                                @elseif ($order->status === 'processing') Diproses
                                @elseif ($order->status === 'completed') Lunas
                                @elseif ($order->status === 'cancelled') Dibatalkan
                                @else {{ $order->status }}
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            @if ($order->tracking_number)
                                <div class="text-xs">
                                    <span class="font-technical-mono text-secondary font-bold">{{ $order->courier }}</span>
                                    <span class="font-technical-mono text-primary block">{{ $order->tracking_number }}</span>
                                </div>
                            @elseif ($order->status === 'pending')
                                <span class="text-[10px] text-on-surface-variant">-</span>
                            @else
                                <span class="text-[10px] text-on-surface-variant/60">Belum dikirim</span>
                            @endif
                        </td>
                        <td class="px-6 py-6 text-right font-headline-sm text-base text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-6">
                            <div class="flex justify-center space-x-3">
                                <a href="{{ route('orders.show', $order) }}">
                                    <button class="px-3 py-1 border-2 border-secondary text-secondary font-bold text-xs uppercase hover:bg-secondary hover:text-on-secondary transition-all rounded">Detail</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-between items-center pt-4">
        <p class="font-label-caps text-[10px] text-on-surface-variant tracking-widest uppercase">Showing {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} Records</p>
        <div class="flex items-center space-x-1">
            @if ($orders->onFirstPage())
                <span class="p-2 border border-outline-variant/30 text-on-surface-variant opacity-30 rounded">
                    <span class="material-symbols-outlined">chevron_left</span>
                </span>
            @else
                <a href="{{ $orders->previousPageUrl() }}" class="p-2 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-low transition-colors rounded">
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
            @endif

            @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="px-4 py-2 font-bold text-xs rounded transition-colors
                    {{ $page == $orders->currentPage() ? 'bg-primary text-on-primary' : 'hover:bg-surface-container-low text-on-surface-variant' }}">
                    {{ $page }}
                </a>
            @endforeach

            @if ($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}" class="p-2 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-low transition-colors rounded">
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>
            @else
                <span class="p-2 border border-outline-variant/30 text-on-surface-variant opacity-30 rounded">
                    <span class="material-symbols-outlined">chevron_right</span>
                </span>
            @endif
        </div>
    </div>
@endif

<script>
    document.querySelectorAll('tr').forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.transform = 'translateX(4px)';
        });
        row.addEventListener('mouseleave', () => {
            row.style.transform = 'translateX(0)';
        });
        row.style.transition = 'transform 0.2s ease-out';
    });
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('border-secondary');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('border-secondary');
        });
    }
</script>
@endsection
