@extends('layouts.owner')

@section('title', 'Arsip Laporan')
@section('page_title', 'Laporan Bisnis Terverifikasi')
@section('page_subtitle', 'Tinjau dan otentikasi laporan administrasi')

@section('topbar_actions')
    <button class="bg-primary text-surface-bright px-6 py-2 rounded font-label-caps text-label-caps hover:opacity-90 transition-all flex items-center gap-2" onclick="window.print()">
        <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
        Ekspor ke PDF
    </button>
@endsection

@section('content')
{{-- Search & Filter Bar --}}
<section class="bg-surface-container-low px-4 md:px-margin-desktop py-6 border-b border-outline-variant/10">
    <div class="max-w-container-max mx-auto flex flex-col md:flex-row gap-gutter items-center">
        <div class="flex-1 w-full relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
            <input class="w-full bg-surface border-none border-b border-outline focus:ring-0 focus:border-secondary pl-10 py-2 font-body-md" placeholder="Cari arsip berdasarkan judul atau nama admin..." type="text" id="reportSearch">
        </div>
        <div class="flex flex-wrap gap-4 w-full md:w-auto">
            <select class="bg-surface border-none border-b border-outline focus:ring-0 focus:border-secondary font-label-caps text-label-caps py-2 min-w-[160px]" id="periodFilter">
                <option value="">PERIODE: SEMUA</option>
                <option value="daily">HARIAN</option>
                <option value="weekly">MINGGUAN</option>
                <option value="monthly">BULANAN</option>
                <option value="yearly">TAHUNAN</option>
            </select>
        </div>
    </div>
</section>

{{-- Content Canvas --}}
<div class="flex-1 grid grid-cols-1 xl:grid-cols-12 gap-0 overflow-hidden">
    {{-- List View --}}
    <section class="xl:col-span-5 border-r border-outline-variant/10 overflow-y-auto" style="max-height: calc(100vh - 280px);">
        <div class="divide-y divide-outline-variant/10">
            @forelse ($sentReports as $report)
                <article class="p-6 cursor-pointer transition-all report-entry hover:bg-surface-container-high group
                    {{ ($activeReport->id ?? null) === $report->id ? 'report-card-active' : '' }}"
                    data-report-id="{{ $report->id }}"
                    data-period="{{ $report->period }}"
                    data-search="{{ Str::lower($report->sender->name ?? '') }} laporan {{ $report->period }} {{ $report->created_at->format('d M Y') }}">
                    <div class="flex justify-between items-start mb-2">
                        <span class="font-technical-mono text-technical-mono text-secondary px-2 py-1 bg-secondary-container/10 border border-secondary/20">ID: #RE-{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <span class="font-label-caps text-[10px] text-on-surface-variant">{{ $report->created_at->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-1">
                        Laporan {{ ucfirst($report->period) }}
                        @if ($report->start_date && $report->end_date)
                            – {{ $report->start_date->format('M d') }} to {{ $report->end_date->format('M d Y') }}
                        @endif
                    </h3>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-5 h-5 rounded-full bg-outline-variant/50 flex items-center justify-center text-[10px] font-bold text-on-surface-variant">
                            {{ substr($report->sender->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="font-body-md text-sm text-on-surface-variant font-bold">Admin: {{ $report->sender->name ?? 'Unknown' }}</span>
                    </div>
                    <p class="font-body-md text-sm text-on-surface-variant line-clamp-2 italic">
                        Pendapatan: Rp {{ number_format($report->total_revenue, 0, ',', '.') }} dari {{ $report->total_orders }} pesanan.
                    </p>
                </article>
            @empty
                <div class="p-8 text-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-4xl mb-4 block">description</span>
                    <p>Belum ada laporan dari admin.</p>
                    <p class="text-xs mt-2">Laporan yang dikirim admin akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Detailed Preview Panel --}}
    <section class="hidden xl:flex xl:col-span-7 bg-surface-container-low p-margin-desktop flex-col gap-6 overflow-y-auto" id="previewPanel">
        @if ($activeReport)
            <div class="bg-surface shadow-xl border border-outline-variant/20 p-12 max-w-3xl mx-auto min-h-[800px] flex flex-col">
                {{-- Letterhead --}}
                <div class="flex justify-between items-start border-b-2 border-primary pb-8 mb-8">
                    <div>
                        <div class="font-headline-md text-headline-md text-primary leading-none uppercase tracking-tighter">DIMITRESCU SPAREPART</div>
                        <div class="font-technical-mono text-xs text-on-surface-variant tracking-widest mt-1">PRIVATE EXECUTIVE ARCHIVE // RE-{{ str_pad($activeReport->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-label-caps text-label-caps mb-1">STATUS VERIFIKASI</div>
                        <div class="flex items-center gap-2 text-secondary">
                            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                            <span class="font-technical-mono font-bold">ASLI TERSERTIFIKASI</span>
                        </div>
                    </div>
                </div>

                {{-- Report Content Header --}}
                <div class="mb-10">
                    <h2 class="font-headline-md text-4xl text-primary mb-4">Laporan {{ ucfirst($activeReport->period) }}</h2>
                    <div class="grid grid-cols-2 gap-y-4">
                        <div>
                            <label class="font-label-caps text-[10px] block text-on-surface-variant">PERIODE LAPORAN</label>
                            <span class="font-body-md">
                                @if ($activeReport->start_date && $activeReport->end_date)
                                    {{ $activeReport->start_date->format('M d') }} – {{ $activeReport->end_date->format('M d, Y') }}
                                @else
                                    {{ $activeReport->created_at->format('d M Y') }}
                                @endif
                            </span>
                        </div>
                        <div>
                            <label class="font-label-caps text-[10px] block text-on-surface-variant">DISUSUN OLEH</label>
                            <span class="font-body-md">{{ $activeReport->sender->name ?? 'Administrator' }} (Kepala Administrator)</span>
                        </div>
                        <div>
                            <label class="font-label-caps text-[10px] block text-on-surface-variant">TANGGAL PENGAJUAN</label>
                            <span class="font-body-md">{{ $activeReport->created_at->format('d F Y') }}</span>
                        </div>
                        <div>
                            <label class="font-label-caps text-[10px] block text-on-surface-variant">AKURASI DATA</label>
                            <span class="font-body-md text-secondary font-bold">99.8% (Terverifikasi via Buku Besar)</span>
                        </div>
                    </div>
                </div>

                {{-- Summary Area --}}
                <div class="flex-1 space-y-6">
                    <div class="bg-surface-container-low p-6 border-l-4 border-secondary">
                        <h4 class="font-label-caps text-secondary mb-2">RINGKASAN EKSEKUTIF</h4>
                        <p class="font-body-lg italic text-primary leading-relaxed">
                            Laporan {{ $activeReport->period }} ini mencakup
                            @if ($activeReport->start_date && $activeReport->end_date)
                                {{ $activeReport->start_date->format('d M Y') }} sampai {{ $activeReport->end_date->format('d M Y') }}
                            @else
                                {{ $activeReport->created_at->format('F Y') }}
                            @endif
                            dengan total pendapatan <strong>Rp {{ number_format($activeReport->total_revenue, 0, ',', '.') }}</strong>
                            dari <strong>{{ $activeReport->total_orders }}</strong> pesanan selesai.
                            Rata-rata nilai pesanan <strong>Rp {{ number_format($activeReport->avg_order_value, 0, ',', '.') }}</strong>.
                        </p>
                    </div>

                    <div class="space-y-4 pt-4">
                        <h4 class="font-label-caps text-on-surface-variant border-b border-outline-variant/30 pb-2">METRIK KEUANGAN UTAMA</h4>
                        <table class="w-full font-technical-mono text-sm">
                            @if ($activeReport->payment_method_stats)
                                @foreach ($activeReport->payment_method_stats as $pm)
                                    <tr class="border-b border-outline-variant/10">
                                        <td class="py-3 text-on-surface-variant uppercase">{{ $pm['method'] ?? 'N/A' }} Pendapatan</td>
                                        <td class="py-3 text-right text-primary font-bold">Rp {{ number_format($pm['revenue'] ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            <tr class="bg-primary/5">
                                <td class="py-4 text-primary font-bold uppercase pl-2">Total Pendapatan {{ ucfirst($activeReport->period) }}</td>
                                <td class="py-4 text-right text-primary font-bold pr-2 text-lg">Rp {{ number_format($activeReport->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>

                    @if ($activeReport->top_products)
                        <div class="space-y-2">
                            <h4 class="font-label-caps text-on-surface-variant border-b border-outline-variant/30 pb-2">PRODUK TERATAS</h4>
                            @foreach ($activeReport->top_products as $tp)
                                <div class="flex justify-between items-center text-sm border-b border-outline-variant/5 py-2">
                                    <span class="font-body-md">{{ $tp['product'] ?? '-' }}</span>
                                    <span class="font-technical-mono text-secondary">{{ $tp['qty'] ?? 0 }} terjual · Rp {{ number_format($tp['revenue'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Action Area / Footer of Doc --}}
                <div class="mt-12 pt-8 border-t border-outline-variant/30 flex justify-between items-center">
                    <div class="flex flex-col gap-1">
                        <div class="w-32 h-16 grayscale opacity-30 bg-surface-container-lowest border border-outline-variant/20 rounded flex items-center justify-center">
                            <span class="font-body-md italic text-on-surface-variant text-xs">Signature</span>
                        </div>
                        <span class="font-label-caps text-[9px]">DITANDATANGANI & DICAP WAKTU DIGITAL</span>
                    </div>
                    <div class="flex gap-4">
                        <button class="bg-primary text-surface-bright px-8 py-4 rounded font-label-caps text-label-caps hover:opacity-90 transition-all flex items-center gap-3 shadow-lg shadow-primary/20" onclick="window.print()">
                            <span class="material-symbols-outlined">print</span>
                            UNDUH PDF / CETAK LAPORAN
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="flex items-center justify-center h-full text-on-surface-variant">
                <div class="text-center">
                    <span class="material-symbols-outlined text-6xl block mb-4">description</span>
                    <p>Pilih laporan untuk melihat detail.</p>
                </div>
            </div>
        @endif
    </section>
</div>

{{-- Recent Transactions --}}
<section class="bg-surface-container-low px-4 md:px-margin-desktop py-6 border-t border-outline-variant/10">
    <div class="max-w-container-max mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-headline-sm text-headline-sm text-primary">Transaksi Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-outline-variant font-label-caps text-label-caps text-on-surface-variant">
                        <th class="pb-3 font-bold">Pesanan</th>
                        <th class="pb-3 font-bold">Pelanggan</th>
                        <th class="pb-3 font-bold text-right">Total</th>
                        <th class="pb-3 font-bold text-center">Pembayaran</th>
                        <th class="pb-3 font-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-md text-sm">
                    @forelse ($recentTransactions as $tx)
                        <tr class="border-b border-outline-variant/10 hover:bg-surface-container-high/30 transition-colors">
                            <td class="py-3 font-technical-mono text-primary">{{ $tx->order_number }}</td>
                            <td class="py-3 font-bold">{{ $tx->user->name }}</td>
                            <td class="py-3 text-right font-technical-mono">Rp {{ number_format($tx->total, 0, ',', '.') }}</td>
                            <td class="py-3 text-center">
                                <span class="px-2 py-0.5 text-[9px] font-label-caps rounded
                                    @if($tx->payment_status === 'paid') bg-green-100 text-green-700
                                    @elseif($tx->payment_status === 'failed') bg-red-100 text-red-700
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">{{ $tx->payment_status }}</span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="px-3 py-1 font-label-caps text-label-caps uppercase text-xs
                                    @if($tx->status === 'completed') bg-secondary/20 text-secondary
                                    @elseif($tx->status === 'cancelled') bg-red-100 text-red-700
                                    @elseif($tx->status === 'processing') bg-yellow-100 text-yellow-800
                                    @else bg-surface-container-high text-on-surface-variant
                                    @endif">{{ $tx->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const entries = document.querySelectorAll('.report-entry');
        const searchInput = document.getElementById('reportSearch');
        const periodFilter = document.getElementById('periodFilter');

        function filterReports() {
            const q = searchInput.value.toLowerCase();
            const period = periodFilter.value.toLowerCase();
            entries.forEach(entry => {
                const searchText = entry.dataset.search || '';
                const entryPeriod = entry.dataset.period || '';
                const matchesSearch = !q || searchText.includes(q);
                const matchesPeriod = !period || entryPeriod === period;
                entry.style.display = matchesSearch && matchesPeriod ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', filterReports);
        periodFilter?.addEventListener('change', filterReports);

        // Click to select report and update preview
        entries.forEach(entry => {
            entry.addEventListener('click', () => {
                const reportId = entry.dataset.reportId;
                if (reportId) {
                    window.location.href = '?report=' + reportId;
                }
            });
        });
    });
</script>
@endpush
@endsection
