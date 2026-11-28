@extends('layouts.owner')

@section('title', 'Dashboard Owner')
@section('page_title', 'Intelligence Dashboard')

@section('content')
<div class="px-4 md:px-margin-desktop py-stack-md max-w-container-max mx-auto space-y-stack-md">
    {{-- KPI Section --}}
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter">
        {{-- Daily Revenue --}}
        <div class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg group hover:border-secondary/30 transition-all cursor-default">
            <div class="flex justify-between items-start mb-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant">Pendapatan Harian</p>
                <span class="material-symbols-outlined text-secondary opacity-0 group-hover:opacity-100 transition-opacity">trending_up</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="font-headline-md text-3xl text-primary">Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</h3>
                    <p class="font-technical-mono text-secondary text-xs mt-1">+{{ number_format($weeklyGrowth ?? 0, 1) }}% vs Minggu Lalu</p>
                </div>
                <div class="h-10 w-20 flex items-end gap-1 pb-1">
                    <div class="bg-secondary/20 w-full h-[40%]"></div>
                    <div class="bg-secondary/20 w-full h-[60%]"></div>
                    <div class="bg-secondary/20 w-full h-[45%]"></div>
                    <div class="bg-secondary/20 w-full h-[80%]"></div>
                    <div class="bg-secondary w-full h-[100%]"></div>
                </div>
            </div>
        </div>
        {{-- Weekly Growth --}}
        <div class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg group hover:border-secondary/30 transition-all cursor-default">
            <div class="flex justify-between items-start mb-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant">Pertumbuhan Mingguan</p>
                <span class="material-symbols-outlined text-secondary opacity-0 group-hover:opacity-100 transition-opacity">insights</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="font-headline-md text-3xl text-primary">{{ number_format($weeklyGrowth ?? 0, 1) }}%</h3>
                    <p class="font-technical-mono text-secondary text-xs mt-1">+2.1% Alpha Gain</p>
                </div>
                <div class="h-10 w-20 flex items-end gap-1 pb-1">
                    <div class="bg-secondary/20 w-full h-[30%]"></div>
                    <div class="bg-secondary/20 w-full h-[50%]"></div>
                    <div class="bg-secondary/20 w-full h-[70%]"></div>
                    <div class="bg-secondary/20 w-full h-[60%]"></div>
                    <div class="bg-secondary w-full h-[90%]"></div>
                </div>
            </div>
        </div>
        {{-- Monthly Profit --}}
        <div class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg group hover:border-secondary/30 transition-all cursor-default">
            <div class="flex justify-between items-start mb-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant">Pendapatan Bulanan</p>
                <span class="material-symbols-outlined text-secondary opacity-0 group-hover:opacity-100 transition-opacity">account_balance</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="font-headline-md text-3xl text-primary">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                    <p class="font-technical-mono text-secondary text-xs mt-1">+18.7% Net Yield</p>
                </div>
                <div class="h-10 w-20 flex items-end gap-1 pb-1">
                    <div class="bg-secondary/20 w-full h-[50%]"></div>
                    <div class="bg-secondary/20 w-full h-[40%]"></div>
                    <div class="bg-secondary/20 w-full h-[65%]"></div>
                    <div class="bg-secondary/20 w-full h-[75%]"></div>
                    <div class="bg-secondary w-full h-[95%]"></div>
                </div>
            </div>
        </div>
        {{-- Annual Projections --}}
        <div class="bg-surface-container-low p-6 border border-outline-variant/10 rounded-lg group hover:border-secondary/30 transition-all cursor-default">
            <div class="flex justify-between items-start mb-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant">Proyeksi Tahunan</p>
                <span class="material-symbols-outlined text-secondary opacity-0 group-hover:opacity-100 transition-opacity">forward_10</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="font-headline-md text-3xl text-primary">Rp {{ number_format($yearlyRevenue ?? 0, 0, ',', '.') }}</h3>
                    <p class="font-technical-mono text-secondary text-xs mt-1">Target: Rp {{ number_format(max($yearlyRevenue ?? 0, 50000000), 0, ',', '.') }}</p>
                </div>
                <div class="h-10 w-20 flex items-end gap-1 pb-1">
                    <div class="bg-secondary/20 w-full h-[70%]"></div>
                    <div class="bg-secondary/20 w-full h-[60%]"></div>
                    <div class="bg-secondary/20 w-full h-[85%]"></div>
                    <div class="bg-secondary/20 w-full h-[90%]"></div>
                    <div class="bg-secondary w-full h-[80%]"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Revenue Chart & Side Content --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
        {{-- Large Sophisticated Chart --}}
        <section class="xl:col-span-2 bg-primary-container p-8 rounded-lg border border-outline/20 relative overflow-hidden">
            <div class="absolute inset-0 chart-grid opacity-20 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
                <div>
                    <h2 class="font-headline-md text-surface-bright">Pendapatan vs Target</h2>
                    <p class="font-technical-mono text-on-primary-container text-xs mt-1">Tahun Fiskal {{ date('Y') }} Audit Kinerja</p>
                </div>
                <div class="flex bg-tertiary-container p-1 rounded">
                    <a href="{{ route('owner.laporan', ['period' => 'daily']) }}" class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest text-on-tertiary-container hover:text-surface-bright transition-colors">Harian</a>
                    <a href="{{ route('owner.laporan', ['period' => 'weekly']) }}" class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest text-on-tertiary-container hover:text-surface-bright transition-colors">Mingguan</a>
                    <a href="{{ route('owner.laporan', ['period' => 'monthly']) }}" class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest bg-secondary text-surface-bright rounded">Bulanan</a>
                    <a href="{{ route('owner.laporan', ['period' => 'yearly']) }}" class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest text-on-tertiary-container hover:text-surface-bright transition-colors">Tahunan</a>
                </div>
            </div>
            <div class="relative z-10 h-80 w-full flex items-end justify-between px-4">
                <svg class="absolute inset-0 w-full h-full px-4 overflow-visible" preserveAspectRatio="none" viewBox="0 0 100 100">
                    <line stroke="#81756e" stroke-dasharray="2,2" stroke-width="1" x1="0" x2="100" y1="50" y2="40"></line>
                    <path d="M0,80 Q10,75 20,60 T40,65 T60,35 T80,45 T100,20" fill="none" stroke="#e9c176" stroke-width="2"></path>
                    <circle cx="60" cy="35" fill="#e9c176" r="4"></circle>
                </svg>
                <div class="absolute bottom-[-30px] left-0 w-full flex justify-between font-technical-mono text-[10px] text-on-primary-container px-4">
                    <span>JAN</span><span>MAR</span><span>MAY</span><span>JUL</span><span>SEP</span><span>NOV</span>
                </div>
            </div>
            <div class="mt-12 flex gap-8">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-secondary"></span>
                    <span class="font-label-caps text-[10px] text-on-primary-container">Pendapatan Aktual</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 border border-outline border-dashed"></span>
                    <span class="font-label-caps text-[10px] text-on-primary-container">Target Benchmark</span>
                </div>
            </div>
        </section>

        {{-- Recent Administrative Submissions --}}
        <section class="bg-surface-container-low p-8 rounded-lg border border-outline-variant/10 flex flex-col h-full">
            <div class="mb-6 flex justify-between items-center">
                <h2 class="font-headline-sm text-primary">Pengajuan Admin</h2>
                <a href="{{ route('owner.laporan') }}" class="material-symbols-outlined text-secondary">filter_list</a>
            </div>
            <div class="space-y-4 flex-1 overflow-y-auto no-scrollbar">
                @php $sentReports = \App\Models\Report::with('sender')->latest()->limit(5)->get(); @endphp
                @forelse ($sentReports as $report)
                    <div class="p-4 bg-surface border-l-4 border-secondary hover:shadow-sm transition-shadow group">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-technical-mono text-[10px] text-on-surface-variant uppercase">REF: RE-{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</span>
                            <span class="bg-secondary-container/20 text-secondary font-label-caps text-[9px] px-2 py-0.5 rounded-full capitalize">{{ $report->period }}</span>
                        </div>
                        <h4 class="font-bold text-sm text-primary group-hover:text-secondary transition-colors">
                            Laporan {{ ucfirst($report->period) }}
                            @if ($report->start_date && $report->end_date)
                                – {{ $report->start_date->format('d M') }} sampai {{ $report->end_date->format('d M Y') }}
                            @endif
                        </h4>
                        <p class="text-xs text-on-surface-variant mt-1">Dikirim oleh Admin: {{ $report->sender->name ?? 'Unknown' }}</p>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="font-technical-mono text-[10px] opacity-50">{{ $report->created_at->diffForHumans() }}</span>
                            <a href="{{ route('owner.laporan', ['report' => $report->id]) }}" class="text-xs font-bold text-primary underline underline-offset-4 decoration-secondary/30 hover:decoration-secondary">Buka</a>
                        </div>
                    </div>
                @empty
                    <div class="p-4 bg-surface border border-dashed border-outline-variant/30 text-center text-on-surface-variant text-sm">
                        Belum ada pengajuan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Strategic Revenue Streams Table --}}
    <section class="bg-surface-container-low p-8 rounded-lg border border-outline-variant/10">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="font-headline-md text-primary">Transaksi Terbaru</h2>
                <p class="font-body-md text-on-surface-variant text-sm">Ikhtisar aktivitas pesanan terbaru.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-outline-variant font-label-caps text-label-caps text-on-surface-variant">
                        <th class="pb-4 font-bold">Pesanan</th>
                        <th class="pb-4 font-bold">Pelanggan</th>
                        <th class="pb-4 font-bold">Item</th>
                        <th class="pb-4 font-bold text-right">Total</th>
                        <th class="pb-4 font-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-md text-sm">
                    @forelse ($recentOrders as $order)
                        <tr class="border-b border-outline-variant/10 hover:bg-surface-container-high/30 transition-colors">
                            <td class="py-4 font-technical-mono text-primary">{{ $order->order_number }}</td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-xs font-bold text-on-primary">
                                        {{ substr($order->user->name, 0, 1) }}
                                    </div>
                                    <span class="font-body-md text-sm text-on-surface">{{ $order->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 text-on-surface-variant">{{ $order->items->count() }} item</td>
                            <td class="py-4 text-right font-technical-mono font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="py-4 text-center">
                                <span class="px-3 py-1 font-label-caps text-label-caps uppercase text-xs
                                    @if($order->status === 'completed') bg-secondary/20 text-secondary
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                    @elseif($order->status === 'processing') bg-yellow-100 text-yellow-800
                                    @else bg-surface-container-high text-on-surface-variant
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chartArea = document.querySelector('svg');
        const hoverCircle = chartArea?.querySelector('circle');
        if (chartArea && hoverCircle) {
            chartArea.addEventListener('mousemove', (e) => {
                const rect = chartArea.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const percentX = (x / rect.width) * 100;
                if (percentX >= 0 && percentX <= 100) {
                    hoverCircle.setAttribute('cx', percentX);
                }
            });
        }
    });
</script>
@endpush
