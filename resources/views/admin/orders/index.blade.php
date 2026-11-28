@extends('layouts.admin')

@section('title', 'Pesanan')
@section('page_title', 'Pesanan')

@section('content')
<div class="mb-stack-lg">
    <p class="font-label-caps text-label-caps text-on-surface-variant">Kelola status pesanan dan catatan pembayaran</p>
</div>

<div class="bg-white border border-outline-variant/20 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Pesanan</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Nama</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-right">Total</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Status</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Pembayaran</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Metode</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Bukti</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Pengiriman</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                @foreach ($orders as $order)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-4 font-technical-mono text-technical-mono text-primary">{{ $order->order_number }}</td>
                        <td class="p-4 font-body-md text-body-md">{{ $order->user->name }}</td>
                        <td class="p-4 font-technical-mono text-technical-mono text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded text-xs font-label-caps tracking-wider
                                @if($order->status === 'completed') bg-secondary/20 text-secondary
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                @elseif($order->status === 'processing') bg-yellow-100 text-yellow-800
                                @else bg-surface-container-high text-on-surface-variant
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded text-xs font-label-caps tracking-wider
                                @if($order->payment_status === 'paid') bg-green-100 text-green-700
                                @elseif($order->payment_status === 'failed') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="text-xs font-technical-mono uppercase tracking-wider text-on-surface-variant">
                                {{ $order->payment_method ?? '-' }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            @if ($order->payment_proof)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($order->payment_proof) }}" target="_blank"
                                    class="text-secondary hover:underline font-label-caps text-label-caps text-xs inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">image</span>
                                    Lihat
                                </a>
                            @else
                                <span class="text-xs text-on-surface-variant">-</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            @if ($order->tracking_number)
                                <span class="text-xs font-technical-mono text-secondary">{{ $order->courier }}</span>
                                <span class="text-xs font-technical-mono text-primary block">{{ $order->tracking_number }}</span>
                            @else
                                <form method="POST" action="{{ route('admin.orders.update-shipping', $order) }}" class="flex gap-1 items-center justify-center">
                                    @csrf @method('PUT')
                                    <select name="courier" class="text-xs border border-outline-variant rounded px-1 py-1 bg-surface-container-low w-20" required>
                                        <option value="">Pilih</option>
                                        <option value="JNE">JNE</option>
                                        <option value="J&T">J&T</option>
                                        <option value="SiCepat">SiCepat</option>
                                        <option value="Pos Indonesia">Pos Indonesia</option>
                                        <option value="GoSend">GoSend</option>
                                        <option value="GrabExpress">GrabExpress</option>
                                        <option value="AnterAja">AnterAja</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <input type="text" name="tracking_number" placeholder="No. Resi" class="text-xs border border-outline-variant rounded px-1 py-1 bg-surface-container-low w-24" required>
                                    <button type="submit" class="bg-secondary text-on-secondary px-2 py-1 rounded text-[10px] font-label-caps hover:bg-secondary-container transition-colors">Simpan</button>
                                </form>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="flex flex-col gap-2 min-w-[160px]">
                                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex gap-1">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="text-xs border border-outline-variant rounded px-1 py-1 bg-surface-container-low w-24">
                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="bg-primary text-on-primary px-2 py-1 rounded text-[10px] font-label-caps hover:bg-primary-container transition-colors">Setel</button>
                                </form>
                                <form method="POST" action="{{ route('admin.orders.update-payment', $order) }}" class="flex gap-1">
                                    @csrf
                                    @method('PUT')
                                    <select name="payment_status" class="text-xs border border-outline-variant rounded px-1 py-1 bg-surface-container-low w-24">
                                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Gagal</option>
                                    </select>
                                    <button type="submit" class="bg-secondary text-on-secondary px-2 py-1 rounded text-[10px] font-label-caps hover:bg-secondary-container transition-colors">Bayar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if ($orders->hasPages())
    <div class="mt-stack-md">{{ $orders->links() }}</div>
@endif
@endsection
