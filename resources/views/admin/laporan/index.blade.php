@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Admin Console')

@section('content')
@if (session('success'))
    <div class="mb-stack-lg bg-secondary/10 border border-secondary/30 p-stack-md flex items-center gap-3">
        <span class="material-symbols-outlined text-secondary">check_circle</span>
        <p class="font-body-md text-body-md text-secondary">{{ session('success') }}</p>
    </div>
@endif

<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <p class="font-label-caps text-label-caps text-secondary mb-2">INTELIJEN BISNIS</p>
        <h2 class="font-display-lg text-display-lg text-primary">Laporan Pendapatan</h2>
    </div>
    <form method="GET" action="{{ route('admin.laporan') }}" class="flex items-end gap-3">
        <div>
            <label class="font-label-caps text-label-caps text-on-surface-variant text-xs block mb-1">Dari</label>
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}"
                class="bg-surface-container-low border border-outline-variant/30 rounded px-2 py-1 text-sm font-body-md">
        </div>
        <div>
            <label class="font-label-caps text-label-caps text-on-surface-variant text-xs block mb-1">Ke</label>
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}"
                class="bg-surface-container-low border border-outline-variant/30 rounded px-2 py-1 text-sm font-body-md">
        </div>
        <button type="submit"
            class="px-4 py-2 bg-primary text-on-primary font-label-caps text-label-caps text-xs rounded hover:bg-primary-container transition-all">Filter</button>
        @if ($startDate || $endDate)
            <a href="{{ route('admin.laporan', ['period' => $period]) }}"
                class="px-4 py-2 border border-outline-variant text-on-surface-variant font-label-caps text-label-caps text-xs rounded hover:text-primary transition-all">Hapus</a>
        @endif
    </form>
</div>

<div class="flex justify-between items-center mb-stack-lg">
    <div class="flex gap-2">
        @php $periods = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan']; @endphp
        @foreach ($periods as $key => $label)
            <a href="{{ route('admin.laporan', array_merge(['period' => $key], request()->only(['start_date', 'end_date']))) }}"
                class="px-4 py-2 rounded font-label-caps text-label-caps text-xs transition-all
                {{ $period === $key ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface-variant hover:text-primary' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
    <form method="POST" action="{{ route('admin.laporan.send') }}" onsubmit="return confirm('Send this report to the owner?')">
        @csrf
        <input type="hidden" name="period" value="{{ $period }}">
        @if ($startDate)<input type="hidden" name="start_date" value="{{ $startDate }}">@endif
        @if ($endDate)<input type="hidden" name="end_date" value="{{ $endDate }}">@endif
        <button type="submit"
            class="px-5 py-2 bg-secondary text-on-secondary font-label-caps text-label-caps text-xs rounded hover:bg-secondary/90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">send</span>
            Kirim ke Owner
        </button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
    <div class="bg-white border border-outline-variant/10 p-stack-md">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Total Pendapatan</p>
        <p class="font-headline-md text-headline-md text-primary mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white border border-outline-variant/10 p-stack-md">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Total Pesanan</p>
        <p class="font-headline-md text-headline-md text-primary mt-2">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white border border-outline-variant/10 p-stack-md">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Rata-rata Nilai Pesanan</p>
        <p class="font-headline-md text-headline-md text-primary mt-2">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white border border-outline-variant/10 p-stack-md">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Periode</p>
        <p class="font-headline-md text-headline-md text-secondary mt-2 capitalize">{{ $period }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-stack-lg">
    <div class="lg:col-span-2 bg-white border border-outline-variant/10 p-stack-md">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Tren Pendapatan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container">
                    <tr>
                        <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Periode</th>
                        <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-right">Pendapatan</th>
                        <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-center">Pesanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/5">
                    @forelse ($revenueData as $data)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-3 font-body-md text-body-md text-primary">{{ $data['label'] }}</td>
                            <td class="p-3 font-technical-mono text-technical-mono text-right">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                            <td class="p-3 text-center font-body-md text-body-md">{{ $data['orders'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="p-4 text-center text-on-surface-variant">Tidak ada data untuk periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-gutter">
        <div class="bg-white border border-outline-variant/10 p-stack-md">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Metode Pembayaran</h3>
            <div class="space-y-3">
                @forelse ($paymentMethodStats as $stat)
                    <div class="flex justify-between items-center">
                        <span class="font-label-caps text-label-caps uppercase text-xs text-on-surface-variant">{{ $stat->payment_method ?? '-' }}</span>
                        <div class="text-right">
                            <span class="font-technical-mono text-technical-mono text-primary text-sm">{{ $stat->total }}x</span>
                            <span class="font-technical-mono text-technical-mono text-on-surface-variant text-xs block">Rp {{ number_format($stat->revenue, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-on-surface-variant text-sm">Tidak ada data pembayaran.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-outline-variant/10 p-stack-md">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Produk Teratas</h3>
            <div class="space-y-3">
                @forelse ($topProducts as $item)
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-body-md text-body-md text-primary text-sm">{{ $item->product->name ?? '-' }}</p>
                            <p class="font-technical-mono text-technical-mono text-on-surface-variant text-xs">{{ $item->total_qty }} terjual</p>
                        </div>
                        <span class="font-technical-mono text-technical-mono text-secondary text-xs">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-on-surface-variant text-sm">Tidak ada data produk.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white border border-outline-variant/10 p-stack-md mb-stack-lg">
    <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Transaksi Terbaru</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Pesanan</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Pelanggan</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-right">Total</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-center">Pembayaran</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                @forelse ($recentOrders as $order)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-3 font-technical-mono text-technical-mono text-xs text-primary">{{ $order->order_number }}</td>
                        <td class="p-3 font-body-md text-body-md text-xs font-bold">{{ $order->user->name }}</td>
                        <td class="p-3 font-technical-mono text-technical-mono text-xs text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-0.5 text-[9px] font-label-caps rounded
                                @if($order->payment_status === 'paid') bg-green-100 text-green-700
                                @elseif($order->payment_status === 'failed') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-800
                                @endif">{{ $order->payment_status }}</span>
                        </td>
                        <td class="p-3 font-technical-mono text-technical-mono text-xs text-on-surface-variant">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-on-surface-variant">Tidak ada transaksi selesai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Sent Reports History --}}
<div class="bg-white border border-outline-variant/10 p-stack-md">
    <h3 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Laporan Terkirim</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Tanggal</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Periode</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-right">Pendapatan</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs text-center">Pesanan</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Rentang</th>
                    <th class="p-3 font-label-caps text-label-caps text-on-surface-variant text-xs">Dikirim Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                @forelse ($sentReports as $report)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-3 font-technical-mono text-technical-mono text-xs text-primary">{{ $report->created_at->format('d M Y H:i') }}</td>
                        <td class="p-3 font-label-caps text-label-caps text-xs capitalize">{{ $report->period }}</td>
                        <td class="p-3 font-technical-mono text-technical-mono text-xs text-right">Rp {{ number_format($report->total_revenue, 0, ',', '.') }}</td>
                        <td class="p-3 text-center font-body-md text-body-md text-xs">{{ $report->total_orders }}</td>
                        <td class="p-3 font-body-md text-body-md text-xs text-on-surface-variant">
                            @if ($report->start_date && $report->end_date)
                                {{ $report->start_date->format('d M Y') }} – {{ $report->end_date->format('d M Y') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="p-3 font-body-md text-body-md text-xs">{{ $report->sender->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-on-surface-variant">Belum ada laporan terkirim.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
