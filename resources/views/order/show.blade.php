<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaction Confirmed | DIMITRESCU SPAREPART</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #fbf9f4; }
    ::-webkit-scrollbar-thumb { background: #d2c4bc; border-radius: 10px; }
</style>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "on-primary-fixed": "#28180d",
                    "surface-container-high": "#eae8e3",
                    "on-background": "#1b1c19",
                    "on-primary-container": "#ac9181",
                    "secondary-fixed-dim": "#e9c176",
                    "secondary-container": "#fed488",
                    "tertiary-fixed-dim": "#c8c6c5",
                    "on-tertiary-fixed-variant": "#474747",
                    "on-tertiary-container": "#989696",
                    "on-surface": "#1b1c19",
                    "error-container": "#ffdad6",
                    "inverse-on-surface": "#f2f1ec",
                    "primary-container": "#3d2b1f",
                    "on-secondary-fixed": "#261900",
                    "secondary-fixed": "#ffdea5",
                    "on-secondary-fixed-variant": "#5d4201",
                    "surface-container": "#f0eee9",
                    "on-primary": "#ffffff",
                    "surface": "#fbf9f4",
                    "outline": "#81756e",
                    "outline-variant": "#d2c4bc",
                    "on-tertiary": "#ffffff",
                    "primary": "#26170c",
                    "primary-fixed-dim": "#dec1af",
                    "on-error": "#ffffff",
                    "error": "#ba1a1a",
                    "tertiary": "#1a1a1a",
                    "inverse-surface": "#30312e",
                    "on-tertiary-fixed": "#1b1c1c",
                    "secondary": "#775a19",
                    "surface-container-lowest": "#ffffff",
                    "primary-fixed": "#fbddca",
                    "tertiary-container": "#2f2f2f",
                    "surface-container-highest": "#e4e2dd",
                    "tertiary-fixed": "#e4e2e1",
                    "surface-dim": "#dbdad5",
                    "on-secondary": "#ffffff",
                    "on-surface-variant": "#4f453f",
                    "surface-tint": "#705a4c",
                    "surface-bright": "#fbf9f4",
                    "surface-variant": "#e4e2dd",
                    "surface-container-low": "#f5f3ee",
                    "inverse-primary": "#dec1af",
                    "on-error-container": "#93000a",
                    "on-secondary-container": "#785a1a",
                    "on-primary-fixed-variant": "#574335",
                    "background": "#fbf9f4"
                },
                "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
                },
                "spacing": {
                    "stack-md": "24px",
                    "container-max": "1280px",
                    "base": "8px",
                    "margin-mobile": "16px",
                    "stack-sm": "12px",
                    "stack-lg": "48px",
                    "margin-desktop": "40px",
                    "gutter": "24px"
                },
                "fontFamily": {
                    "label-caps": ["Inter", "sans-serif"],
                    "display-lg-mobile": ["Playfair Display", "serif"],
                    "body-lg": ["Inter", "sans-serif"],
                    "technical-mono": ["Courier Prime", "monospace"],
                    "headline-md": ["Playfair Display", "serif"],
                    "display-lg": ["Playfair Display", "serif"],
                    "body-md": ["Inter", "sans-serif"],
                    "headline-sm": ["Playfair Display", "serif"]
                },
                "fontSize": {
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                    "display-lg-mobile": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "technical-mono": ["13px", {"lineHeight": "1.2", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}]
                }
            }
        }
    }
</script>
</head>
<body class="font-body-md text-on-surface selection:bg-secondary-fixed-dim selection:text-on-secondary-fixed overflow-x-hidden">
<main class="min-h-screen flex flex-col items-center py-stack-lg px-margin-mobile md:px-margin-desktop">
    <div class="w-full max-w-3xl flex flex-col gap-stack-md">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-center">{{ session('success') }}</div>
        @endif

        <!-- Success Header Section -->
        <div class="text-center animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-primary mb-stack-sm text-on-primary">
                <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'wght' 200;">check_circle</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-primary mb-2">Transaksi Dikonfirmasi</h1>
            <p class="font-body-md text-on-surface-variant max-w-md mx-auto">
                Pesanan Anda telah berhasil dibuat. Anda akan menerima konfirmasi dan detail pelacakan melalui email.
            </p>
            <div class="mt-4 inline-flex items-center gap-2 bg-surface-container-high px-4 py-1.5 rounded-full border border-outline-variant/30">
                <span class="font-technical-mono text-technical-mono uppercase text-secondary">Ref: {{ $order->order_number }}</span>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <span class="font-technical-mono text-technical-mono text-on-surface-variant">Order #{{ $order->id }}</span>
            </div>
        </div>

        @php
            $estimatedArrival = $order->created_at->addDays(5);
        @endphp

        <!-- Bento Layout Detail Cards -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter mt-stack-sm">
            <!-- Main Order Summary -->
            <div class="md:col-span-8 bg-surface border border-outline-variant/10 p-stack-md">
                <div class="flex justify-between items-end mb-stack-md border-b border-outline-variant/20 pb-4">
                    <div>
                        <span class="font-label-caps text-label-caps text-secondary uppercase">Detail Pengiriman</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary">{{ $order->order_number }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="font-technical-mono text-technical-mono text-on-surface-variant">{{ $order->items->count() }} item(s)</span>
                    </div>
                </div>

                <!-- Order Items -->
                <table class="w-full font-body-md border-collapse">
                    <tbody class="divide-y divide-outline-variant/10">
                        @foreach ($order->items as $item)
                            <tr class="group/row">
                                <td class="py-3">
                                    <span class="font-medium">{{ $item->product->name }}</span>
                                    <span class="text-on-surface-variant text-sm block">Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </td>
                                <td class="py-3 text-right text-primary font-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="group/row bg-surface-container-low/30">
                            <td class="py-5 font-bold text-primary">Total</td>
                            <td class="py-5 text-right font-headline-sm text-secondary" id="total-display">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Shipping Address Info -->
                <div class="mt-stack-md grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                    <div>
                        <span class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block">Alamat Pengiriman</span>
                        <p class="font-body-md leading-relaxed">
                            {{ Auth::user()->name }}<br/>
                            {!! nl2br(e($order->shipping_address)) !!}
                        </p>
                        @if ($order->notes)
                            <p class="text-on-surface-variant text-sm mt-2 italic">Note: {{ $order->notes }}</p>
                        @endif
                    </div>
                    <div>
                        <span class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block">Estimasi Tiba</span>
                        <p class="font-body-md leading-relaxed">
                            {{ $estimatedArrival->format('M d, Y') }}<br/>
                            <span class="text-secondary flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-sm">schedule</span>
                                Tanda Tangan Diperlukan
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Secondary Side Details -->
            <div class="md:col-span-4 flex flex-col gap-gutter">
                <!-- Status Card -->
                <div class="bg-primary-container p-stack-md border border-outline-variant/10 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-10">
                        <span class="material-symbols-outlined text-8xl text-on-primary">payments</span>
                    </div>
                    <span class="font-label-caps text-label-caps text-on-primary-container uppercase mb-stack-sm block">Status Pesanan</span>
                    <div class="flex items-center gap-stack-sm mb-4">
                        <div class="flex flex-col">
                            <span class="text-on-primary font-bold capitalize">{{ $order->status }}</span>
                            <span class="text-on-primary-container font-technical-mono text-xs">{{ $order->created_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-on-primary-container/20">
                        <span class="text-on-primary-container text-xs block mb-1">Status Pembayaran</span>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full
                                @if ($order->payment_status === 'paid') bg-green-400 shadow-[0_0_8px_#4ade80]
                                @elseif ($order->payment_status === 'failed') bg-red-400
                                @else bg-secondary-fixed shadow-[0_0_8px_#ffdea5]
                                @endif"></span>
                            <span class="text-on-primary font-technical-mono text-xs uppercase tracking-widest">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                        @if ($order->payment_method)
                            <span class="text-on-primary-container text-[10px] block mt-2 font-technical-mono uppercase tracking-wider">
                                Metode: {{ strtoupper($order->payment_method) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Trust Badge Card -->
                <div class="bg-white p-stack-md border border-outline-variant/10 flex flex-col items-center text-center">
                    <div class="w-16 h-16 border-2 border-secondary rounded-full flex items-center justify-center mb-stack-sm">
                        <span class="material-symbols-outlined text-secondary text-3xl" style="font-variation-settings: 'FILL' 1;">verified</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm text-primary text-lg">Kualitas Terverifikasi</span>
                    <p class="text-on-surface-variant text-xs mt-2 px-2">
                        Setiap produk dalam pesanan ini telah diperiksa dan tersertifikasi keasliannya.
                    </p>
                    <div class="mt-4 w-full h-12 bg-surface-container-low flex items-center justify-center rounded">
                        <span class="font-technical-mono text-technical-mono text-secondary text-xs uppercase tracking-widest">SPAREPART ORIGINAL</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tracking Timeline -->
        <div class="bg-white border border-outline-variant/10 p-stack-md">
            <div class="flex items-center justify-between mb-stack-md">
                <h2 class="font-headline-sm text-headline-sm text-primary">Tracking Pengiriman</h2>
                @if ($order->tracking_number)
                    <span class="font-technical-mono text-technical-mono text-secondary text-xs">{{ $order->courier }}: {{ $order->tracking_number }}</span>
                @endif
            </div>
            <div class="grid grid-cols-5 gap-2 relative">
                @php
                    $steps = [
                        ['label' => 'Pesanan Dibuat', 'done' => true, 'icon' => 'receipt_long', 'date' => $order->created_at->format('d M')],
                        ['label' => 'Pembayaran', 'done' => $order->payment_status === 'paid', 'icon' => 'payments', 'date' => $order->payment_status === 'paid' ? ($order->updated_at->format('d M') ?? '-') : '-'],
                        ['label' => 'Diproses', 'done' => $order->shipped_at || $order->status === 'processing' || $order->status === 'completed', 'icon' => 'inventory_2', 'date' => $order->shipped_at ? $order->shipped_at->format('d M') : ($order->status === 'processing' || $order->status === 'completed' ? 'Proses' : '-')],
                        ['label' => 'Dikirim', 'done' => !!$order->tracking_number, 'icon' => 'local_shipping', 'date' => $order->tracking_number ? ($order->shipped_at ? $order->shipped_at->format('d M') : '-') : '-'],
                        ['label' => 'Diterima', 'done' => $order->status === 'completed', 'icon' => 'check_circle', 'date' => $order->status === 'completed' ? ($order->updated_at->format('d M') ?? '-') : '-'],
                    ];
                    $current = 0;
                    foreach ($steps as $i => $step) { if ($step['done']) $current = $i; }
                @endphp
                <!-- Progress Bar Background -->
                <div class="absolute top-4 left-[10%] right-[10%] h-0.5 bg-outline-variant/30 -translate-y-1/2"></div>
                <!-- Progress Bar Active -->
                <div class="absolute top-4 left-[10%] h-0.5 bg-secondary -translate-y-1/2 transition-all duration-500"
                     style="width: {{ $current > 0 ? ($current / 4) * 100 : 0 }}%"></div>
                @foreach ($steps as $i => $step)
                    <div class="flex flex-col items-center text-center relative z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mb-2 transition-all duration-500
                            {{ $step['done'] ? 'bg-secondary text-on-secondary shadow-[0_0_12px_rgba(119,90,25,0.3)]' : ($i === $current && !$step['done'] ? 'bg-secondary/20 text-secondary border-2 border-secondary' : 'bg-surface-container-high text-on-surface-variant/50') }}">
                            <span class="material-symbols-outlined text-sm">{{ $step['icon'] }}</span>
                        </div>
                        <span class="font-label-caps text-[9px] leading-tight {{ $step['done'] ? 'text-secondary font-bold' : 'text-on-surface-variant' }}">
                            {{ $step['label'] }}
                        </span>
                        <span class="font-technical-mono text-[8px] text-on-surface-variant/60 mt-0.5">{{ $step['date'] }}</span>
                    </div>
                @endforeach
            </div>
            @if ($order->tracking_number)
                <div class="mt-4 p-3 bg-secondary/5 border border-secondary/20 rounded flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary">local_shipping</span>
                    <div>
                        <p class="font-label-caps text-label-caps text-xs text-secondary font-bold">{{ $order->courier }}</p>
                        <p class="font-technical-mono text-technical-mono text-primary text-sm">{{ $order->tracking_number }}</p>
                    </div>
                    <a href="https://www.google.com/search?q={{ urlencode($order->courier . ' cek resi ' . $order->tracking_number) }}"
                       target="_blank"
                       class="ml-auto text-secondary hover:text-primary transition-colors font-label-caps text-[10px] underline">
                        Lacak
                    </a>
                </div>
            @endif
        </div>

        <!-- Payment Section -->
        @if ($order->payment_method !== 'cod' && $order->payment_status !== 'paid')
            <div class="bg-white border border-outline-variant/10 p-stack-md">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-stack-sm">Selesaikan Pembayaran</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mb-stack-md">Transfer ke rekening di bawah, lalu unggah bukti pembayaran.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mb-stack-md">
                    <div class="bg-surface-container-low p-4 rounded border border-outline-variant/10">
                        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2">Transfer Bank</p>
                        <p class="font-body-lg text-body-lg font-bold text-primary">{{ config('payment.bank_name') }} {{ config('payment.account_number') }}</p>
                        <p class="font-technical-mono text-technical-mono text-on-surface-variant">a.n. {{ config('payment.account_holder') }}</p>
                    </div>
                    <div class="bg-surface-container-low p-4 rounded border border-outline-variant/10">
                        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2">Total Pembayaran</p>
                        <p class="font-headline-sm text-headline-sm font-bold text-secondary">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        <p class="font-technical-mono text-technical-mono text-on-surface-variant">Order: {{ $order->order_number }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block">Unggah Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" accept="image/jpg,image/jpeg,image/png" required
                            class="block w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-label-caps file:bg-primary file:text-on-primary hover:file:bg-primary-container">
                        @error('payment_proof') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                        class="px-8 py-3 bg-primary text-on-primary font-label-caps text-label-caps hover:bg-primary-container transition-all active:scale-[0.98]">
                        Upload Proof
                    </button>
                </form>
            </div>
        @elseif ($order->payment_proof)
            <div class="bg-white border border-outline-variant/10 p-stack-md flex items-center gap-4">
                <span class="material-symbols-outlined text-green-600 text-3xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <div>
                    <p class="font-body-md text-body-md font-bold text-primary">Bukti Pembayaran Terunggah</p>
                    <a href="{{ Storage::url($order->payment_proof) }}" target="_blank" class="font-technical-mono text-technical-mono text-secondary hover:underline">Lihat Bukti</a>
                </div>
            </div>
        @elseif ($order->payment_method === 'cod')
            <div class="bg-white border border-outline-variant/10 p-stack-md flex items-center gap-4">
                <span class="material-symbols-outlined text-secondary text-3xl" style="font-variation-settings: 'FILL' 1;">payments</span>
                <div>
                    <p class="font-body-md text-body-md font-bold text-primary">Cash on Delivery</p>
                    <p class="font-technical-mono text-technical-mono text-on-surface-variant">Bayar saat paket diterima.</p>
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-stack-md mt-stack-md border-t border-outline-variant/20 pt-stack-md">
            <a class="group flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors" href="{{ route('orders.index') }}">
                <span class="material-symbols-outlined transition-transform group-hover:-translate-x-1">arrow_back</span>
                <span class="font-label-caps text-label-caps uppercase">Kembali ke Pesanan</span>
            </a>
            <div class="flex gap-4 w-full md:w-auto">
                <button onclick="window.print()" class="flex-1 md:flex-none flex items-center justify-center gap-2 border-2 border-secondary px-8 py-3 text-secondary font-bold hover:bg-secondary/5 transition-colors active:scale-95">
                    <span class="material-symbols-outlined">print</span>
                    <span class="font-label-caps text-label-caps uppercase">Cetak Nota</span>
                </button>
                <a href="{{ route('customer.dashboard') }}" class="flex-1 md:flex-none bg-primary text-on-primary px-10 py-3 font-bold hover:bg-primary-container transition-colors active:scale-95 shadow-lg shadow-primary/10 text-center">
                    <span class="font-label-caps text-label-caps uppercase">Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Technical Detail Footer -->
        <footer class="mt-stack-lg text-center pb-stack-lg">
            <p class="font-technical-mono text-technical-mono text-on-surface-variant/40 uppercase tracking-widest text-[10px]">
                Encrypted Session ID: {{ $order->id }}-DS-PAY-CONFIRM-{{ $order->created_at->format('Ymd') }} &bull; Terverifikasi oleh Buku Besar Dimitrescu
            </p>
        </footer>
    </div>
</main>

<div class="fixed top-0 left-0 w-full h-full pointer-events-none -z-10 opacity-40 overflow-hidden">
    <div class="absolute -top-[20%] -left-[10%] w-[60%] h-[60%] bg-primary-fixed blur-[120px] opacity-20 rounded-full"></div>
    <div class="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] bg-secondary-fixed-dim blur-[100px] opacity-10 rounded-full"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const totals = document.getElementById('total-display');
        if (totals) {
            totals.style.opacity = '0';
            setTimeout(() => {
                totals.style.transition = 'opacity 0.6s ease';
                totals.style.opacity = '1';
            }, 300);
        }
    });
</script>
</body>
</html>