@extends('layouts.customer')

@section('title', 'Keranjang')

@section('content')
<div class="mb-stack-lg">
    <h1 class="font-display-lg text-display-lg mb-2">Pilihan Terkurasi</h1>
    <p class="font-technical-mono text-technical-mono uppercase tracking-widest text-outline">
        {{ $cartItems->count() }} item di keranjang
    </p>
</div>

@if ($cartItems->isEmpty())
    <div class="text-center py-20">
        <span class="material-symbols-outlined text-6xl text-outline mb-4">shopping_cart</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Keranjang Anda Kosong</h3>
        <p class="text-on-surface-variant mb-6">Jelajahi katalog kami untuk menemukan sparepart yang tepat untuk kendaraan Anda.</p>
        <a href="{{ route('shop') }}" class="inline-block bg-primary text-on-primary px-8 py-4 rounded font-bold hover:bg-on-primary-fixed-variant transition-all">
            <span class="flex items-center gap-2">
                <span>Jelajahi Katalog</span>
                <span class="material-symbols-outlined text-xl">arrow_forward</span>
            </span>
        </a>
    </div>
@else
    <div class="flex flex-col lg:grid lg:grid-cols-12 gap-gutter">
        <!-- Shopping Cart List -->
        <div class="lg:col-span-8 space-y-stack-md">
            @foreach ($cartItems as $item)
                @php
                    $subtotal = $item->product->price * $item->quantity;
                @endphp
                <div class="cart-item-row flex items-start gap-stack-md p-stack-sm bg-surface border border-outline-variant/10 rounded-lg">
                    <div class="w-32 h-32 flex-shrink-0 bg-surface-container-high overflow-hidden rounded">
                        @if ($item->product->image)
                            <img class="w-full h-full object-cover" src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-outline">
                                <span class="material-symbols-outlined text-3xl">image</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow flex flex-col justify-between py-1">
                        <div>
                            <div class="flex justify-between items-start">
                                <a href="{{ route('shop.show', $item->product) }}" class="hover:text-secondary transition-colors">
                                    <h3 class="font-headline-sm text-headline-sm">{{ $item->product->name }}</h3>
                                </a>
                                <span class="font-body-md text-body-md text-secondary font-bold">Rp {{ number_format($item->product->price, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-on-surface-variant text-sm mt-1">
                                {{ $item->product->category->name ?? 'SPAREPART' }}
                                @if ($item->product->stock > 0)
                                    | Stok: {{ $item->product->stock }}
                                @endif
                            </p>
                            <div class="mt-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-secondary text-sm" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                                <span class="font-technical-mono text-technical-mono text-secondary uppercase">Kualitas Terverifikasi</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="cart-quantity-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="quantity" value="{{ $item->quantity }}">
                                <div class="flex items-center border border-outline-variant rounded-lg">
                                    <button type="button" class="qty-minus px-3 py-1 hover:bg-surface-variant transition-colors text-lg">-</button>
                                    <span class="qty-display px-4 py-1 font-technical-mono border-x border-outline-variant">{{ str_pad($item->quantity, 2, '0', STR_PAD_LEFT) }}</span>
                                    <button type="button" class="qty-plus px-3 py-1 hover:bg-surface-variant transition-colors text-lg">+</button>
                                </div>
                            </form>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST" class="cart-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-outline hover:text-error transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                    <span class="font-label-caps text-label-caps">Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($suggestedProducts->isNotEmpty())
                <div class="border-t border-outline-variant/20 pt-8 mt-12">
                    <p class="font-label-caps text-label-caps text-on-surface-variant mb-4">Anda mungkin juga tertarik:</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($suggestedProducts as $suggested)
                            <a href="{{ route('shop.show', $suggested) }}" class="aspect-square bg-surface-container-low border border-outline-variant/10 rounded p-2 flex flex-col items-center justify-center text-center group hover:border-secondary/30 transition-all">
                                @if ($suggested->image)
                                    <div class="w-full flex-1 overflow-hidden rounded mb-2">
                                        <img src="{{ $suggested->image_url }}" alt="{{ $suggested->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </div>
                                @else
                                    <span class="material-symbols-outlined text-outline text-3xl mb-2">precision_manufacturing</span>
                                @endif
                                <span class="text-[10px] font-label-caps text-primary">{{ $suggested->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Order Summary Card -->
        <aside class="lg:col-span-4">
            <div class="bg-surface-container-low p-stack-md rounded-lg border border-outline-variant/20 sticky top-32">
                <h2 class="font-headline-sm text-headline-sm mb-6 border-b border-outline-variant/20 pb-4">Ringkasan Transaksi</h2>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md">Subtotal</span>
                        <span class="font-technical-mono">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex justify-between items-end mb-8 pt-4 border-t border-primary/10">
                    <div>
                        <span class="font-label-caps text-label-caps text-outline uppercase block mb-1">Total Dibayar</span>
                        <span class="font-headline-md text-headline-md text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <span class="font-technical-mono text-secondary text-xs pb-1">IDR</span>
                </div>
                <div class="space-y-3">
                    <a href="{{ route('checkout') }}" class="block w-full bg-primary text-on-primary py-4 rounded font-bold hover:bg-on-primary-fixed-variant transition-all active:scale-[0.98] text-center">
                        <span class="flex items-center justify-center gap-2">
                            <span>Lanjut ke Checkout</span>
                            <span class="material-symbols-outlined text-xl">lock</span>
                        </span>
                    </a>
                    <button class="w-full border-2 border-secondary text-secondary py-4 rounded font-bold hover:bg-secondary/5 transition-all active:scale-[0.98]">
                        Generate Proforma Invoice
                    </button>
                </div>
                <div class="mt-8 p-4 bg-surface-variant/30 rounded border border-secondary/10 flex items-start gap-3">
                    <span class="material-symbols-outlined text-secondary">verified</span>
                    <div>
                        <p class="text-xs font-bold uppercase text-primary mb-1">Keaslian Terjamin</p>
                        <p class="text-[11px] text-on-surface-variant leading-relaxed">Setiap item telah diperiksa dan diverifikasi oleh tim kualitas kami. Jaminan sparepart original disertakan.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.cart-quantity-form').forEach(form => {
        const minusBtn = form.querySelector('.qty-minus');
        const plusBtn = form.querySelector('.qty-plus');
        const display = form.querySelector('.qty-display');
        const hiddenInput = form.querySelector('input[name="quantity"]');

        let qty = parseInt(hiddenInput.value);

        minusBtn.addEventListener('click', () => {
            if (qty > 1) {
                qty--;
                updateQty();
                submitForm();
            }
        });

        plusBtn.addEventListener('click', () => {
            qty++;
            updateQty();
            submitForm();
        });

        function updateQty() {
            hiddenInput.value = qty;
            display.textContent = qty.toString().padStart(2, '0');
        }

        function submitForm() {
            const formData = new FormData(form);
            formData.set('_method', 'PUT');
            fetch(form.action, {
                method: 'POST',
                body: new URLSearchParams(formData),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            }).then(r => {
                if (r.ok) location.reload();
            });
        }
    });

    document.querySelectorAll('.cart-delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Hapus item ini dari keranjang?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush