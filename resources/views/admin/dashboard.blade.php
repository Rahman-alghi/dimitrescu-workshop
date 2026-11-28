@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Admin Console')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <p class="font-label-caps text-label-caps text-secondary mb-2">ADMINISTRASI SISTEM</p>
        <h2 class="font-display-lg text-display-lg text-primary">Ikhtisar Platform</h2>
        <p class="font-technical-mono text-technical-mono text-on-surface-variant mt-2">SYSTEM_STATUS: OPTIMAL // SESSION_REF: {{ strtoupper(Str::random(8)) }}-ADMIN</p>
    </div>
    <div class="flex gap-stack-sm">
        <a href="{{ route('admin.orders') }}"
            class="px-6 py-2 border-2 border-secondary text-secondary font-label-caps text-label-caps hover:bg-secondary hover:text-on-secondary transition-all inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">receipt_long</span>
            Ekspor Laporan
        </a>
        <a href="{{ route('admin.users.create') }}"
            class="px-6 py-2 bg-primary text-on-primary font-label-caps text-label-caps flex items-center gap-2 hover:bg-primary-container transition-all">
            <span class="material-symbols-outlined text-sm">person_add</span>
            Tambah Pengguna
        </a>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter mb-stack-lg">
    <div class="col-span-12 lg:col-span-5 bg-white border border-outline-variant/10 p-stack-md relative overflow-hidden group">
        <div class="relative z-10">
            <p class="font-label-caps text-label-caps text-on-surface-variant">Total Pendapatan Platform</p>
            <h3 class="font-headline-md text-headline-md text-primary mt-2 group-hover:translate-x-1 transition-transform">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
            <div class="mt-stack-md flex items-center gap-2 text-green-700">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                <span class="font-technical-mono text-technical-mono">{{ $stats['total_orders'] }} TRANSAKSI SELESAI</span>
            </div>
        </div>
        <div class="absolute right-0 bottom-0 opacity-5 pointer-events-none">
            <span class="material-symbols-outlined text-[120px]">payments</span>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-outline-variant/10">
            <div class="h-full bg-secondary" style="width: {{ min($stats['total_orders'] > 0 ? 100 : 0, 100) }}%"></div>
        </div>
    </div>

    <div class="col-span-6 lg:col-span-3 bg-white border border-outline-variant/10 p-stack-md flex flex-col justify-between">
        <div>
            <p class="font-label-caps text-label-caps text-on-surface-variant">Member Aktif</p>
            <h3 class="font-headline-md text-headline-md text-primary mt-1">{{ number_format($stats['customers']) }}</h3>
        </div>
        <div class="flex -space-x-2 mt-stack-md overflow-hidden">
            @php
                $avatars = ['JD', 'ML', 'TR', 'AK', 'BW'];
            @endphp
            @foreach ($avatars as $i => $initials)
                @if ($i < min($stats['customers'], 3))
                    <div class="w-8 h-8 rounded-full border-2 border-white bg-primary-fixed flex items-center justify-center text-[10px] font-bold">{{ $initials }}</div>
                @endif
            @endforeach
            @if ($stats['customers'] > 3)
                <div class="w-8 h-8 rounded-full border-2 border-white bg-surface-variant flex items-center justify-center text-[10px] font-bold">+{{ $stats['customers'] - 3 }}</div>
            @endif
        </div>
    </div>

    <div class="col-span-6 lg:col-span-4 bg-white border border-outline-variant/10 p-stack-md">
        <div class="flex justify-between items-start">
            <div>
                <p class="font-label-caps text-label-caps text-on-surface-variant">Kesehatan Inventaris</p>
                <h3 class="font-headline-md text-headline-md text-secondary mt-1">{{ $stats['inventory_health'] }}%</h3>
            </div>
            <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">verified</span>
        </div>
        <div class="mt-stack-md space-y-2">
            <div class="flex justify-between text-xs font-technical-mono">
                <span>STOK KRITIS</span>
                <span class="text-error">{{ $stats['stock_out'] }} SKU</span>
            </div>
            <div class="w-full bg-surface-container-highest h-1">
                <div class="bg-secondary h-full transition-all" style="width: {{ $stats['inventory_health'] }}%"></div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter mb-stack-lg">
    <div class="col-span-12 lg:col-span-8 bg-white border border-outline-variant/10">
        <div class="p-gutter border-b border-outline-variant/10 flex justify-between items-center">
            <h4 class="font-headline-sm text-headline-sm text-primary">Kinerja Bengkel Mitra</h4>
            <a href="{{ route('admin.bengkel.index') }}" class="font-technical-mono text-technical-mono text-on-surface-variant hover:text-secondary">LIHAT_SEMUA_MITRA</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-gutter py-4 font-label-caps text-label-caps text-on-surface-variant">Nama Entitas</th>
                        <th class="px-gutter py-4 font-label-caps text-label-caps text-on-surface-variant">Status</th>
                        <th class="px-gutter py-4 font-label-caps text-label-caps text-on-surface-variant">Kontak</th>
                        <th class="px-gutter py-4 font-label-caps text-label-caps text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/5 font-body-md">
                    @forelse ($garages as $garage)
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-gutter py-4 font-bold text-primary">{{ $garage->name }}</td>
                            <td class="px-gutter py-4">
                                <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold border uppercase tracking-widest
                                    {{ $garage->status === 'active' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-surface-container-high text-on-surface-variant border-outline-variant' }}">
                                    {{ $garage->status }}
                                </span>
                            </td>
                            <td class="px-gutter py-4 font-technical-mono text-on-surface-variant">{{ $garage->phone }}</td>
                            <td class="px-gutter py-4">
                                <a href="{{ route('admin.bengkel.edit', $garage) }}" class="material-symbols-outlined text-on-surface-variant hover:text-secondary transition-colors text-sm">edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter py-8 text-center text-on-surface-variant">Belum ada bengkel mitra terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-span-12 lg:col-span-4 space-y-gutter">
        <div class="bg-primary text-on-primary p-gutter relative group overflow-hidden">
            <h4 class="font-label-caps text-label-caps border-b border-on-primary/20 pb-2 mb-stack-md flex items-center gap-2">
                <span class="material-symbols-outlined text-sm animate-pulse text-secondary-fixed">warning</span>
                Peringatan Sistem
            </h4>
            <div class="space-y-4">
                @if ($stats['pending_verifications'] > 0)
                    <div class="flex gap-4">
                        <div class="w-1 bg-secondary-fixed h-auto"></div>
                        <div>
                            <p class="font-body-md font-bold text-secondary-fixed">Verifikasi Owner Tertunda</p>
                            <p class="text-xs opacity-80 mt-1">{{ $stats['pending_verifications'] }} owner(s) awaiting verification approval.</p>
                            <a href="{{ route('admin.verifications') }}" class="font-technical-mono text-[10px] mt-2 block opacity-50 hover:opacity-100">REVIEW NOW // ID: AUTH-{{ strtoupper(Str::random(4)) }}</a>
                        </div>
                    </div>
                @endif
                @if ($stats['pending_orders'] > 0)
                    <div class="flex gap-4">
                        <div class="w-1 bg-outline h-auto"></div>
                        <div>
                            <p class="font-body-md font-bold text-on-primary">Pesanan Tertunda</p>
                            <p class="text-xs opacity-80 mt-1">{{ $stats['pending_orders'] }} order(s) require status update.</p>
                            <a href="{{ route('admin.orders') }}" class="font-technical-mono text-[10px] mt-2 block opacity-50 hover:opacity-100">PROCESS NOW</a>
                        </div>
                    </div>
                @endif
                @if ($stats['pending_verifications'] == 0 && $stats['pending_orders'] == 0)
                    <div class="flex gap-4">
                        <div class="w-1 bg-green-400 h-auto"></div>
                        <div>
                            <p class="font-body-md font-bold text-green-300">Semua Sistem Normal</p>
                            <p class="text-xs opacity-80 mt-1">No pending alerts. Platform is operating optimally.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.products') }}" class="bg-white border border-outline-variant/10 p-4 hover:border-secondary transition-colors group flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform mb-2">inventory_2</span>
                <span class="font-label-caps text-label-caps text-[10px]">Kelola Inventaris</span>
            </a>
            <a href="{{ route('admin.bengkel.index') }}" class="bg-white border border-outline-variant/10 p-4 hover:border-secondary transition-colors group flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform mb-2">precision_manufacturing</span>
                <span class="font-label-caps text-label-caps text-[10px]">Bengkel Mitra</span>
            </a>
            <a href="{{ route('admin.verifications') }}" class="bg-white border border-outline-variant/10 p-4 hover:border-secondary transition-colors group flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform mb-2">verified_user</span>
                <span class="font-label-caps text-label-caps text-[10px]">Verifikasi Owner</span>
            </a>
            <a href="{{ route('admin.bookings') }}" class="bg-white border border-outline-variant/10 p-4 hover:border-secondary transition-colors group flex flex-col items-center text-center">
                <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform mb-2">build</span>
                <span class="font-label-caps text-label-caps text-[10px]">Booking Servis</span>
            </a>
        </div>
    </div>
</div>

<div class="relative bg-primary-container h-48 w-full flex items-center overflow-hidden border border-outline-variant/20 mb-stack-lg">
    <div class="absolute inset-0 opacity-20 bg-gradient-to-r from-primary to-primary-container"></div>
    <div class="relative z-10 px-gutter max-w-2xl">
        <h5 class="text-on-primary font-headline-sm text-headline-sm italic">"Quality is never an accident; it is always the result of intelligent effort."</h5>
        <p class="text-on-primary-container font-label-caps text-label-caps mt-2">— DIMITRESCU SPAREPART</p>
    </div>
    <div class="absolute right-gutter bottom-gutter">
        <span class="font-technical-mono text-technical-mono text-secondary-fixed opacity-30">ENCRYPTED_DATA_STREAM_v4.2</span>
    </div>
</div>
@endsection
