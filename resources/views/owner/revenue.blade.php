@extends('layouts.owner')

@section('title', 'Wawasan Pendapatan')
@section('page_title', 'Wawasan Pendapatan')
@section('page_subtitle', 'Analitik pendapatan real-time dan metrik kinerja')

@section('content')
<div class="px-4 md:px-margin-desktop py-stack-md max-w-container-max mx-auto space-y-stack-md">
    {{-- KPI Cards --}}
    <section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-gutter">
        <div class="bg-surface-container-low p-5 border border-outline-variant/10 rounded-lg">
            <p class="font-label-caps text-label-caps text-on-surface-variant text-xs">Hari Ini</p>
            <h3 class="font-headline-sm text-headline-sm text-primary mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-surface-container-low p-5 border border-outline-variant/10 rounded-lg">
            <p class="font-label-caps text-label-caps text-on-surface-variant text-xs">Minggu Ini</p>
            <h3 class="font-headline-sm text-headline-sm text-primary mt-1">Rp {{ number_format($weeklyRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-surface-container-low p-5 border border-outline-variant/10 rounded-lg">
            <p class="font-label-caps text-label-caps text-on-surface-variant text-xs">Bulan Ini</p>
            <h3 class="font-headline-sm text-headline-sm text-primary mt-1">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-surface-container-low p-5 border border-outline-variant/10 rounded-lg">
            <p class="font-label-caps text-label-caps text-on-surface-variant text-xs">Tahun Ini</p>
            <h3 class="font-headline-sm text-headline-sm text-primary mt-1">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-primary-container p-5 border border-outline/10 rounded-lg">
            <p class="font-label-caps text-label-caps text-on-primary-container text-xs">Sepanjang Masa</p>
            <h3 class="font-headline-sm text-headline-sm text-surface-bright mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
    </section>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-gutter">
        {{-- Daily Revenue Chart (30 days) --}}
        <section class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Pendapatan Harian</h2>
                    <p class="font-technical-mono text-technical-mono text-on-surface-variant text-xs">30 Hari Terakhir</p>
                </div>
                <span class="font-technical-mono text-technical-mono text-secondary">Rp {{ number_format($dailyRevenue->sum('total'), 0, ',', '.') }}</span>
            </div>
            @php $dailyMax = $dailyRevenue->max('total') ?: 1; @endphp
            <div class="flex items-end gap-[3px] h-48">
                @foreach ($dailyRevenue as $day)
                    <div class="flex-1 flex flex-col items-center group relative">
                        <div class="absolute bottom-full mb-1 hidden group-hover:block bg-primary-container text-surface-bright text-[9px] px-1 py-0.5 rounded whitespace-nowrap z-10 font-technical-mono">
                            Rp {{ number_format($day['total'], 0, ',', '.') }}
                        </div>
                        <div class="w-full bg-secondary/30 hover:bg-secondary transition-colors rounded-t"
                            style="height: {{ max(($day['total'] / $dailyMax) * 100, 1) }}%">
                        </div>
                        @if ($loop->index % 5 === 0 || $loop->last)
                            <span class="text-[7px] text-on-surface-variant mt-1 font-technical-mono">{{ $day['label'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Monthly Revenue Chart (12 months) --}}
        <section class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Pendapatan Bulanan</h2>
                    <p class="font-technical-mono text-technical-mono text-on-surface-variant text-xs">12 Bulan Terakhir</p>
                </div>
                <span class="font-technical-mono text-technical-mono text-secondary">Rp {{ number_format($monthlyRevenueChart->sum('total'), 0, ',', '.') }}</span>
            </div>
            @php $monthlyMax = $monthlyRevenueChart->max('total') ?: 1; @endphp
            <div class="flex items-end gap-2 h-48">
                @foreach ($monthlyRevenueChart as $month)
                    <div class="flex-1 flex flex-col items-center group relative">
                        <div class="absolute bottom-full mb-1 hidden group-hover:block bg-primary text-surface-bright text-[9px] px-1 py-0.5 rounded whitespace-nowrap z-10 font-technical-mono">
                            Rp {{ number_format($month['total'], 0, ',', '.') }}
                        </div>
                        <div class="w-full bg-secondary hover:bg-secondary/80 transition-colors rounded-t"
                            style="height: {{ max(($month['total'] / $monthlyMax) * 100, 1) }}%">
                        </div>
                        <span class="text-[7px] text-on-surface-variant mt-1 font-technical-mono">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Bottom Row: Payment Methods + Top Products + Recent Transactions --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
        {{-- Payment Methods --}}
        <section class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-6">Metode Pembayaran</h2>
            <div class="space-y-4">
                @forelse ($paymentMethodStats as $stat)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">{{ $stat->payment_method ?? '-' }}</span>
                            <span class="font-technical-mono text-technical-mono text-primary">Rp {{ number_format($stat->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                            @php $pct = $totalRevenue > 0 ? ($stat->revenue / $totalRevenue) * 100 : 0; @endphp
                            <div class="bg-secondary h-full rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-on-surface-variant mt-0.5">
                            <span class="font-technical-mono">{{ $stat->total }} transaksi</span>
                            <span class="font-technical-mono">{{ number_format($pct, 1) }}%</span>
                        </div>
                    </div>
                @empty
                    <p class="text-on-surface-variant text-sm">Tidak ada data pembayaran.</p>
                @endforelse
            </div>
        </section>

        {{-- Top Products --}}
        <section class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-6">Produk Teratas</h2>
            <div class="space-y-4">
                @forelse ($topProducts as $i => $item)
                    <div class="flex items-center gap-4">
                        <span class="w-6 h-6 rounded-full bg-secondary/20 text-secondary flex items-center justify-center font-technical-mono text-xs font-bold">#{{ $i + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="font-body-md text-body-md text-primary truncate">{{ $item->product->name ?? '-' }}</p>
                            <p class="font-technical-mono text-technical-mono text-on-surface-variant text-xs">{{ $item->total_qty }} terjual</p>
                        </div>
                        <span class="font-technical-mono text-technical-mono text-secondary text-sm">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-on-surface-variant text-sm">Tidak ada data produk.</p>
                @endforelse
            </div>
        </section>

        {{-- Recent Transactions --}}
        <section class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-headline-sm text-headline-sm text-primary">Transaksi Terbaru</h2>
                <span class="font-technical-mono text-technical-mono text-secondary">{{ $totalOrders }} total</span>
            </div>
            <div class="space-y-3">
                @forelse ($recentTransactions as $tx)
                    <div class="flex justify-between items-start p-3 bg-surface border border-outline-variant/10 rounded">
                        <div class="min-w-0 flex-1">
                            <p class="font-technical-mono text-technical-mono text-xs text-primary truncate">{{ $tx->order_number }}</p>
                            <p class="text-xs text-on-surface-variant truncate">{{ $tx->user->name }}</p>
                        </div>
                        <div class="text-right ml-2">
                            <p class="font-technical-mono text-technical-mono text-xs">Rp {{ number_format($tx->total, 0, ',', '.') }}</p>
                            <span class="text-[9px] font-label-caps px-1.5 py-0.5 rounded
                                @if($tx->status === 'completed') bg-secondary/20 text-secondary
                                @elseif($tx->status === 'cancelled') bg-red-100 text-red-700
                                @elseif($tx->status === 'processing') bg-yellow-100 text-yellow-800
                                @else bg-surface-container-high text-on-surface-variant
                                @endif">{{ $tx->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-on-surface-variant text-sm text-center py-4">Belum ada transaksi.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
