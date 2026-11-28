<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Dimitrescu Sparepart</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        charcoal: '#3d2b1f',
                        gold: '#c5a059',
                        cream: '#fbf9f4',
                        surface: '#f4f1ea',
                    },
                    fontFamily: {
                        'display-lg': ['Playfair Display', 'serif'],
                        'headline-md': ['Playfair Display', 'serif'],
                        'body-md': ['Inter', 'sans-serif'],
                        'label-caps': ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fbf9f4;
            color: #3d2b1f;
        }
        h1, h2, h3, .font-serif, .font-display-lg, .font-headline-md {
            font-family: 'Playfair Display', serif;
        }
        input[type="radio"]:checked {
            background-color: #c5a059;
            border-color: #c5a059;
        }
        input[type="radio"] {
            border-color: #c5a059;
            color: #c5a059;
        }
        textarea:focus {
            border-color: #c5a059 !important;
            ring-color: #c5a059 !important;
            outline: none;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    {{-- TopNavBar --}}
    <header class="bg-charcoal text-cream py-6 px-8 flex justify-between items-center sticky top-0 z-50 shadow-md">
        <div class="flex items-center space-x-2">
            <span class="text-2xl font-serif tracking-widest uppercase">Dimitrescu Sparepart</span>
        </div>
        <nav class="hidden md:flex space-x-8 text-sm uppercase tracking-widest">
            <a class="hover:text-gold transition-colors" href="{{ route('shop') }}">Toko</a>
            <a class="hover:text-gold transition-colors" href="{{ route('cart.index') }}">Keranjang</a>
            <a class="hover:text-gold transition-colors" href="{{ route('orders.index') }}">Pesanan</a>
        </nav>
        <div class="flex items-center space-x-6">
            <a class="hover:text-gold" href="{{ route('profile.edit') }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                </svg>
            </a>
            <a class="hover:text-gold" href="{{ route('cart.index') }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                </svg>
            </a>
        </div>
    </header>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="bg-gold/10 border-b border-gold/30 text-charcoal px-8 py-4 text-sm">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border-b border-red-200 text-red-700 px-8 py-4 text-sm">{{ session('error') }}</div>
    @endif

    {{-- Main Content --}}
    <main class="flex-grow container mx-auto px-4 py-12 max-w-5xl">
        <div class="mb-12 text-center">
            <h1 class="text-4xl font-serif mb-2">Finalisasi Pesanan</h1>
            <p class="text-charcoal/60 uppercase tracking-widest text-xs">Review pesanan dan pilih metode pembayaran</p>
        </div>

        <form method="POST" action="{{ route('orders.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            @csrf

            {{-- Left Column: Shipping & Payment --}}
            <div class="lg:col-span-2 space-y-12">
                {{-- Shipping --}}
                <section>
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="w-8 h-8 rounded-full border border-gold flex items-center justify-center text-gold text-sm">01</span>
                        <h2 class="text-2xl font-serif">Alamat Pengiriman</h2>
                    </div>
                    <div class="bg-white p-8 border border-charcoal/5 shadow-sm">
                        <div class="mb-6">
                            <label class="block text-xs uppercase tracking-widest text-charcoal/60 mb-2 font-semibold" for="shipping_address">Alamat Lengkap</label>
                            <textarea class="w-full bg-cream/30 border-charcoal/10 p-4 focus:ring-1 focus:ring-gold text-charcoal" id="shipping_address" name="shipping_address" placeholder="Masukkan alamat pengiriman lengkap Anda..." rows="3">{{ old('shipping_address', Auth::user()->address ?? '') }}</textarea>
                            @error('shipping_address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest text-charcoal/60 mb-2 font-semibold" for="notes">Catatan Pengiriman (Opsional)</label>
                            <textarea class="w-full bg-cream/30 border-charcoal/10 p-4 focus:ring-1 focus:ring-gold text-charcoal" id="notes" name="notes" placeholder="Instruksi khusus untuk kurir..." rows="2">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Payment --}}
                <section>
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="w-8 h-8 rounded-full border border-gold flex items-center justify-center text-gold text-sm">02</span>
                        <h2 class="text-2xl font-serif">Metode Pembayaran</h2>
                    </div>
                    <div class="space-y-4">
                        @php
                            $paymentMethods = [
                                'cod' => ['label' => 'Cash on Delivery (COD)', 'desc' => 'Bayar saat barang diterima di kediaman Anda.'],
                                'ewallet' => ['label' => 'E-Wallet', 'desc' => 'GoPay, OVO, Dana, ShopeePay, dll.'],
                                'mbanking' => ['label' => 'Mobile Banking', 'desc' => 'BCA, Mandiri, BRI, BNI, dll.'],
                                'qris' => ['label' => 'QRIS', 'desc' => 'Scan QRIS via e-wallet atau m-banking dengan mudah.'],
                            ];
                        @endphp
                        @foreach ($paymentMethods as $key => $method)
                            <label class="relative flex items-center p-6 bg-white border border-charcoal/5 cursor-pointer hover:border-gold/50 transition-all group">
                                <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method', 'cod') === $key ? 'checked' : '' }} class="w-5 h-5 mr-4" required>
                                <div class="flex-grow">
                                    <div class="flex items-center mb-1">
                                        <span class="font-semibold text-charcoal">{{ $method['label'] }}</span>
                                    </div>
                                    <p class="text-sm text-charcoal/60 ml-0">{{ $method['desc'] }}</p>
                                </div>
                            </label>
                        @endforeach
                        @error('payment_method') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </section>
            </div>

            {{-- Right Column: Order Summary --}}
            <div class="lg:col-span-1">
                <aside class="sticky top-28 space-y-6">
                    <div class="bg-charcoal text-cream p-8 shadow-2xl">
                        <h2 class="text-2xl font-serif mb-8 border-b border-cream/10 pb-4">Ringkasan Pesanan</h2>

                        <div class="space-y-6 mb-8">
                            @foreach ($cartItems as $item)
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-sm font-medium">{{ $item->product->name }}</h4>
                                        <p class="text-xs text-cream/50 mt-1 uppercase tracking-tighter">Jumlah: {{ $item->quantity }}</p>
                                    </div>
                                    <span class="text-sm font-medium">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-cream/20 pt-6 space-y-3">
                            <div class="flex justify-between text-xs uppercase tracking-widest text-cream/60">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs uppercase tracking-widest text-cream/60">
                                <span>Ongkos Kirim</span>
                                <span class="text-gold italic">Gratis</span>
                            </div>
                            <div class="flex justify-between items-center pt-4 mt-2 border-t border-cream/10">
                                <span class="text-sm font-serif italic text-gold">Total</span>
                                <span class="text-2xl font-serif">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-10 bg-gold hover:bg-[#b38f4d] text-charcoal font-semibold py-4 uppercase tracking-[0.2em] text-xs transition-all duration-300 shadow-lg hover:shadow-gold/20">
                            Place Order
                        </button>
                        <p class="text-[10px] text-cream/40 text-center mt-6 uppercase tracking-widest leading-relaxed">
                            Dengan memesan, Anda menyetujui <br>
                            <a class="underline hover:text-gold" href="#">Ketentuan Layanan</a> &amp; <a class="underline hover:text-gold" href="#">Kebijakan Privasi</a>
                        </p>
                    </div>

                    <div class="flex items-center justify-center space-x-4 px-4 py-3 border border-charcoal/10 rounded-sm opacity-60">
                        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                        </svg>
                        <span class="text-[10px] uppercase tracking-[0.15em] font-medium">Diamankan dengan Enkripsi SSL 256-bit</span>
                    </div>
                </aside>
            </div>
        </form>
    </main>

    {{-- Footer --}}
    <footer class="bg-charcoal text-cream pt-20 pb-10 border-t border-gold/20">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="md:col-span-1">
                <span class="text-2xl font-serif tracking-widest uppercase mb-6 block">Dimitrescu Sparepart</span>
                <p class="text-cream/50 text-xs leading-relaxed max-w-xs">Sparepart premium dan aksesoris otomotif dengan sentuhan klasik.</p>
            </div>
            <div>
                <h5 class="text-gold uppercase tracking-widest text-xs font-bold mb-6">Toko</h5>
                <ul class="text-cream/60 text-xs space-y-4">
                    <li><a class="hover:text-gold transition-colors" href="{{ route('shop') }}">Semua Produk</a></li>
                    <li><a class="hover:text-gold transition-colors" href="{{ route('cart.index') }}">Keranjang</a></li>
                    <li><a class="hover:text-gold transition-colors" href="{{ route('orders.index') }}">Pesanan</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-gold uppercase tracking-widest text-xs font-bold mb-6">Bantuan</h5>
                <ul class="text-cream/60 text-xs space-y-4">
                    <li><a class="hover:text-gold transition-colors" href="#">Hubungi Kami</a></li>
                    <li><a class="hover:text-gold transition-colors" href="#">Info Pengiriman</a></li>
                    <li><a class="hover:text-gold transition-colors" href="#">Retur</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-gold uppercase tracking-widest text-xs font-bold mb-6">Newsletter</h5>
                <p class="text-cream/60 text-xs mb-4">Dapatkan info produk terbaru.</p>
                <div class="flex border-b border-cream/20 pb-2">
                    <input class="bg-transparent border-none text-xs w-full focus:ring-0 p-0 placeholder-cream/30" placeholder="Alamat Email" type="email"/>
                    <button class="text-gold uppercase text-[10px] tracking-widest ml-2">Gabung</button>
                </div>
            </div>
        </div>
        <div class="container mx-auto px-4 border-t border-cream/5 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-[10px] text-cream/30 uppercase tracking-[0.2em] mb-4 md:mb-0">&copy; {{ date('Y') }} Dimitrescu Sparepart. Otomotif Premium.</p>
        </div>
    </footer>
</body>
</html>
