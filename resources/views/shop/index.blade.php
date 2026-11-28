<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dimitrescu Sparepart | Kualitas Terjamin</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .inner-glow-gold { box-shadow: inset 0 0 10px rgba(119, 90, 25, 0.1); }
    .transition-understate { transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .hero-gradient { background: linear-gradient(to bottom, rgba(251, 249, 244, 0) 0%, rgba(251, 249, 244, 1) 100%); }
    @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
    .animate-float { animation: float 6s ease-in-out infinite; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #fbf9f4; }
    ::-webkit-scrollbar-thumb { background: #d2c4bc; border-radius: 10px; }
</style>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "tertiary-container": "#2f2f2f", "error-container": "#ffdad6",
                    "surface-dim": "#dbdad5", "surface-container-lowest": "#ffffff",
                    "on-error-container": "#93000a", "on-tertiary-container": "#989696",
                    "primary-fixed": "#fbddca", "on-error": "#ffffff",
                    "on-secondary-container": "#785a1a", "on-secondary-fixed": "#261900",
                    "tertiary": "#1a1a1a", "secondary-container": "#fed488",
                    "tertiary-fixed": "#e4e2e1", "on-primary-fixed": "#28180d",
                    "on-surface": "#1b1c19", "surface-bright": "#fbf9f4",
                    "inverse-on-surface": "#f2f1ec", "surface-container-low": "#f5f3ee",
                    "secondary-fixed": "#ffdea5", "inverse-primary": "#dec1af",
                    "surface-container": "#f0eee9", "primary": "#26170c",
                    "on-tertiary": "#ffffff", "inverse-surface": "#30312e",
                    "error": "#ba1a1a", "primary-container": "#3d2b1f",
                    "on-tertiary-fixed": "#1b1c1c", "tertiary-fixed-dim": "#c8c6c5",
                    "outline-variant": "#d2c4bc", "on-primary": "#ffffff",
                    "on-tertiary-fixed-variant": "#474747", "on-primary-fixed-variant": "#574335",
                    "primary-fixed-dim": "#dec1af", "surface-tint": "#705a4c",
                    "surface-container-high": "#eae8e3", "surface": "#fbf9f4",
                    "background": "#fbf9f4", "secondary-fixed-dim": "#e9c176",
                    "on-secondary": "#ffffff", "secondary": "#775a19",
                    "on-background": "#1b1c19", "surface-variant": "#e4e2dd",
                    "on-surface-variant": "#4f453f", "on-secondary-fixed-variant": "#5d4201",
                    "outline": "#81756e", "surface-container-highest": "#e4e2dd",
                    "on-primary-container": "#ac9181"
                },
                borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
                spacing: { "stack-sm": "12px", "stack-lg": "48px", "base": "8px", "margin-mobile": "16px", "gutter": "24px", "container-max": "1280px", "stack-md": "24px", "margin-desktop": "40px" },
                fontFamily: {                     "technical-mono": ["Courier Prime", "monospace"],
                    "label-caps": ["Inter", "sans-serif"],
                    "headline-md": ["Playfair Display", "serif"],
                    "headline-sm": ["Playfair Display", "serif"],
                    "body-md": ["Inter", "sans-serif"],
                    "body-lg": ["Inter", "sans-serif"],
                    "display-lg-mobile": ["Playfair Display", "serif"],
                    "display-lg": ["Playfair Display", "serif"] },
                fontSize: { "technical-mono": ["13px", { lineHeight: "1.2", fontWeight: "400" }], "label-caps": ["12px", { lineHeight: "1", letterSpacing: "0.1em", fontWeight: "700" }], "headline-md": ["32px", { lineHeight: "1.3", fontWeight: "600" }], "headline-sm": ["24px", { lineHeight: "1.4", fontWeight: "600" }], "body-md": ["16px", { lineHeight: "1.5", fontWeight: "400" }], "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }], "display-lg-mobile": ["32px", { lineHeight: "1.2", fontWeight: "700" }], "display-lg": ["48px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "700" }] }
            },
        },
    }
</script>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-secondary-fixed selection:text-on-secondary-fixed">

<header class="w-full sticky top-0 z-50 border-b border-outline-variant/10 bg-surface/95 backdrop-blur-md">
    <nav class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-base max-w-container-max mx-auto">
        <div class="flex items-center gap-stack-md">
            <button onclick="toggleShopMenu()" class="md:hidden p-2 hover:bg-surface-container rounded-full transition-colors">
                <span class="material-symbols-outlined text-primary" id="shop-menu-icon">menu</span>
            </button>
            <a class="font-headline-md text-headline-md font-bold tracking-tight text-primary" href="{{ route('shop') }}">DIMITRESCU</a>
        </div>
        <div class="hidden md:flex items-center gap-gutter">
            <a class="font-label-caps text-label-caps text-secondary border-b-2 border-secondary pb-1" href="{{ route('shop') }}">Sparepart</a>
            @foreach ($categories as $cat)
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors duration-300" href="{{ route('shop', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        <div class="flex items-center gap-2 md:gap-base">
            @auth
                @php
                    $dashboardUrl = match(Auth::user()->role) {
                        'admin' => route('admin.dashboard'),
                        'owner' => route('owner.dashboard'),
                        default => route('customer.dashboard'),
                    };
                @endphp
                <a href="{{ $dashboardUrl }}" class="p-2 hover:bg-surface-container rounded-full transition-colors">
                    <span class="material-symbols-outlined text-primary">dashboard</span>
                </a>
                <a href="{{ $dashboardUrl }}" class="p-2 hover:bg-surface-container rounded-full transition-colors">
                    <span class="material-symbols-outlined text-primary">person</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-primary border border-primary px-3 md:px-4 py-2 rounded hover:bg-primary hover:text-on-primary transition-all text-sm md:text-base">Masuk</a>
                <a href="{{ route('register') }}" class="font-label-caps text-label-caps bg-primary text-on-primary px-3 md:px-4 py-2 rounded hover:opacity-90 transition-opacity text-sm md:text-base">Daftar</a>
            @endauth
        </div>
    </nav>
    {{-- Mobile menu drawer --}}
    <div id="shop-mobile-menu" class="md:hidden hidden bg-surface border-t border-outline-variant/10 px-margin-mobile py-4">
        <div class="flex flex-col gap-3">
            <a class="font-label-caps text-label-caps text-secondary py-2" href="{{ route('shop') }}">Sparepart</a>
            @foreach ($categories as $cat)
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-2" href="{{ route('shop', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>
</header>

<main>
    {{-- Hero Section --}}
    <section class="relative min-h-[500px] md:min-h-[700px] lg:min-h-[921px] flex flex-col justify-center overflow-hidden px-margin-mobile md:px-margin-desktop bg-surface-container-low">
        <div class="absolute inset-0 z-0">
            <div class="w-full h-full opacity-30 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1600');"></div>
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative z-10 max-w-container-max mx-auto w-full grid grid-cols-1 md:grid-cols-12 gap-gutter items-center">
            <div class="md:col-span-7 space-y-stack-md">
                <div class="flex items-center gap-2">
                    <span class="h-[1px] w-12 bg-secondary"></span>
                    <span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest">Est. 2024</span>
                </div>
                <h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg text-primary max-w-2xl leading-tight">
                    Kualitas<br/>Sparepart Terjamin
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
                    Menyediakan sparepart berkualitas tinggi dengan jaminan keaslian. Temukan komponen terbaik untuk kendaraan Anda.
                </p>
                <div class="flex flex-wrap gap-gutter pt-base">
                    <form method="GET" action="{{ route('shop') }}" class="flex gap-2 w-full max-w-lg">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari sparepart..." class="flex-1 bg-surface border-2 border-primary px-6 py-4 font-body-md focus:ring-0 focus:border-secondary transition-colors">
                        <button type="submit" class="bg-primary text-surface px-8 py-4 font-bold border-2 border-primary hover:bg-primary-container transition-all">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mt-6">
            <div class="bg-secondary/10 border border-secondary/30 text-secondary px-6 py-4 flex items-center gap-3">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mt-6">
            <div class="bg-error-container/10 border border-error/30 text-error px-6 py-4 flex items-center gap-3">
                <span class="material-symbols-outlined">error</span>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Category Cards --}}
    @if ($categories->isNotEmpty())
    <section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        @php $catChunks = $categories->take(2); @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
            @foreach ($catChunks as $cat)
            <div class="group relative overflow-hidden h-[300px] md:h-[500px] lg:h-[600px] border border-outline-variant/20 cursor-pointer">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800');"></div>
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                <div class="absolute inset-0 p-margin-desktop flex flex-col justify-end">
                    <div class="bg-surface/95 backdrop-blur p-stack-md translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h2 class="font-headline-md text-headline-md text-primary mb-2">{{ $cat->name }}</h2>
                        <p class="text-on-surface-variant mb-4">{{ $cat->products_count ?? $cat->products->count() }} produk tersedia</p>
                        <a href="{{ route('shop', ['category' => $cat->id]) }}" class="font-label-caps text-label-caps text-secondary flex items-center gap-2 group-hover:gap-4 transition-all">
                            LIHAT KATEGORI <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Trust Section --}}
    <section class="bg-surface-container-highest py-stack-lg border-y border-outline-variant/10">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
            <div class="text-center mb-stack-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-2">Keunggulan Terverifikasi</h2>
                <p class="text-on-surface-variant max-w-2xl mx-auto">Komitmen kami terhadap keaslian dan kualitas adalah mutlak. Setiap produk melalui proses verifikasi ketat.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="text-center p-stack-md">
                    <div class="w-16 h-16 rounded-full bg-secondary-container flex items-center justify-center mx-auto mb-stack-sm">
                        <span class="material-symbols-outlined text-secondary text-3xl">verified_user</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Keaslian Terjamin</h3>
                    <p class="text-on-surface-variant">Setiap produk dilacak dari rantai pasok terpercaya dengan jaminan keaslian penuh.</p>
                </div>
                <div class="text-center p-stack-md">
                    <div class="w-16 h-16 rounded-full bg-secondary-container flex items-center justify-center mx-auto mb-stack-sm">
                        <span class="material-symbols-outlined text-secondary text-3xl">precision_manufacturing</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Kualitas Premium</h3>
                    <p class="text-on-surface-variant">Sparepart original dengan standar kualitas tertinggi untuk performa kendaraan optimal.</p>
                </div>
                <div class="text-center p-stack-md">
                    <div class="w-16 h-16 rounded-full bg-secondary-container flex items-center justify-center mx-auto mb-stack-sm">
                        <span class="material-symbols-outlined text-secondary text-3xl">local_shipping</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Pengiriman Cepat</h3>
                    <p class="text-on-surface-variant">Logistik handal dengan jaminan keamanan paket hingga sampai ke tangan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Grid --}}
    <section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="flex justify-between items-end mb-stack-md">
            <div>
                <span class="font-label-caps text-label-caps text-secondary uppercase">Koleksi</span>
                <h2 class="font-headline-md text-headline-md text-primary">Pilihan Terkurasi</h2>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('shop') }}" class="text-primary font-label-caps text-label-caps border-b-2 border-primary pb-1 hover:text-secondary hover:border-secondary transition-all">LIHAT SEMUA</a>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="text-center py-20">
                <span class="material-symbols-outlined text-6xl text-outline mb-4">search_off</span>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-on-surface-variant">Coba ubah filter atau kata kunci pencarian Anda.</p>
                <a href="{{ route('shop') }}" class="inline-block mt-4 bg-primary text-on-primary px-6 py-2 text-sm font-bold">Reset Filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
                @foreach ($products as $product)
                <div class="group bg-white border border-outline-variant/10 p-4 transition-understate hover:shadow-xl hover:-translate-y-1">
                    <a href="{{ route('shop.show', $product) }}">
                        <div class="relative aspect-[3/4] overflow-hidden mb-4 bg-surface-container-low">
                            @if ($product->stock > 0 && $product->stock <= 5)
                                <div class="absolute top-2 left-2 z-10">
                                    <span class="bg-surface/90 text-[10px] font-bold px-2 py-1 flex items-center gap-1 border border-secondary/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-600 animate-pulse"></span> Sisa {{ $product->stock }}
                                    </span>
                                </div>
                            @endif
                            @if ($product->image)
                                <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110" style="background-image: url('{{ $product->image_url }}');"></div>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-outline bg-surface-variant/20">
                                    <span class="material-symbols-outlined text-4xl">image</span>
                                </div>
                            @endif
                            @if ($product->stock < 1)
                                <div class="absolute inset-0 bg-primary/60 flex items-center justify-center">
                                    <span class="bg-surface text-primary px-4 py-2 font-label-caps text-label-caps">STOK HABIS</span>
                                </div>
                            @endif
                        </div>
                    </a>
                    <p class="font-technical-mono text-technical-mono text-secondary mb-1">{{ $product->category->name ?? 'SPAREPART' }}</p>
                    <a href="{{ route('shop.show', $product) }}">
                        <h3 class="font-headline-sm text-headline-sm text-primary group-hover:text-secondary transition-colors">{{ $product->name }}</h3>
                    </a>
                    <div class="flex justify-between items-center border-t border-outline-variant/10 pt-4 mt-4">
                        <span class="font-bold text-lg text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @auth
                            @if (Auth::user()->isCustomer() && $product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="text-primary hover:text-secondary transition-colors">
                                        <span class="material-symbols-outlined">add_circle</span>
                                    </button>
                                </form>
                            @elseif ($product->stock > 0)
                                <a href="{{ route('shop.show', $product) }}" class="text-primary hover:text-secondary transition-colors">
                                    <span class="material-symbols-outlined">visibility</span>
                                </a>
                            @endif
                        @else
                            @if ($product->stock > 0)
                                <a href="{{ route('login') }}" class="text-primary hover:text-secondary transition-colors">
                                    <span class="material-symbols-outlined">add_circle</span>
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
            <div class="mt-stack-lg flex justify-center">
                <div class="flex gap-2">
                    @if ($products->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant opacity-50"><span class="material-symbols-outlined">chevron_left</span></span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary transition-all"><span class="material-symbols-outlined">chevron_left</span></a>
                    @endif
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center border font-technical-mono text-xs transition-all {{ $page == $products->currentPage() ? 'border-secondary bg-secondary text-on-primary' : 'border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary' }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                    @endforeach
                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary transition-all"><span class="material-symbols-outlined">chevron_right</span></a>
                    @else
                        <span class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant opacity-50"><span class="material-symbols-outlined">chevron_right</span></span>
                    @endif
                </div>
            </div>
            @endif
        @endif
    </section>

    {{-- Newsletter Section --}}
    <section class="relative py-stack-lg overflow-hidden bg-primary-container text-surface px-margin-mobile md:px-margin-desktop">
        <div class="absolute top-0 right-0 p-8 opacity-10 animate-float">
            <span class="material-symbols-outlined text-[200px]" style="font-variation-settings: 'FILL' 0, 'wght' 100;">lock</span>
        </div>
        <div class="relative z-10 max-w-container-max mx-auto text-center">
            <div class="inline-block border border-secondary/40 px-4 py-2 mb-stack-sm">
                <span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase">Khusus Member</span>
            </div>
            <h2 class="font-headline-md text-headline-md mb-stack-sm">Jadilah Member</h2>
            <p class="text-on-primary-container max-w-xl mx-auto mb-stack-md text-lg">
                Dapatkan akses awal ke produk terbaru, penawaran khusus, dan layanan kurasi pribadi.
            </p>
            <div class="flex flex-col md:flex-row gap-gutter max-w-2xl mx-auto items-end">
                <div class="flex-1 w-full text-left">
                    <label class="font-label-caps text-label-caps text-secondary-fixed-dim mb-2 block">EMAIL</label>
                    <input class="w-full bg-transparent border-b-2 border-outline-variant/30 focus:border-secondary-fixed-dim focus:ring-0 transition-colors py-3 text-white placeholder:text-on-primary-container/30" placeholder="email@anda.com" type="email">
                </div>
                <a href="{{ route('register') }}" class="w-full md:w-auto bg-secondary-fixed text-primary px-10 py-4 font-bold hover:bg-secondary-fixed-dim transition-all flex items-center justify-center gap-2">
                    DAFTAR <span class="material-symbols-outlined">chevron_right</span>
                </a>
            </div>
        </div>
    </section>
</main>

<footer class="w-full border-t border-secondary/20 bg-tertiary">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop py-stack-lg max-w-container-max mx-auto">
        <div class="md:col-span-2 space-y-stack-md">
            <a class="font-headline-sm text-headline-sm text-secondary-fixed block" href="{{ route('shop') }}">DIMITRESCU SPAREPART</a>
            <p class="text-on-tertiary/60 font-body-md max-w-sm">
                Penyedia sparepart berkualitas dengan jaminan keaslian. Kepuasan adalah standar kami.
            </p>
        </div>
        <div class="space-y-stack-sm">
            <h4 class="font-label-caps text-label-caps text-secondary-fixed uppercase">Tautan</h4>
            <div class="flex flex-col gap-2">
                <a class="font-label-caps text-label-caps text-on-tertiary/60 hover:text-secondary-fixed transition-all" href="{{ route('shop') }}">Katalog</a>
                <a class="font-label-caps text-label-caps text-on-tertiary/60 hover:text-secondary-fixed transition-all" href="{{ route('bookings.index') }}">Booking Servis</a>
                <a class="font-label-caps text-label-caps text-on-tertiary/60 hover:text-secondary-fixed transition-all" href="{{ route('orders.index') }}">Pesanan</a>
            </div>
        </div>
        <div class="space-y-stack-sm">
            <h4 class="font-label-caps text-label-caps text-secondary-fixed uppercase">Lokasi</h4>
            <p class="text-on-tertiary/60 font-body-md">
                Indonesia<br/>
                Kualitas Terjamin
            </p>
        </div>
    </div>
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pb-stack-md border-t border-white/5 pt-stack-md">
        <p class="font-body-md text-body-md text-on-tertiary/40 text-center md:text-left uppercase tracking-widest">
            &copy; {{ date('Y') }} DIMITRESCU SPAREPART. HAK CIPTA DILINDUNGI.
        </p>
    </div>
</footer>

<script>
    function toggleShopMenu() {
        const menu = document.getElementById('shop-mobile-menu');
        const icon = document.getElementById('shop-menu-icon');
        menu.classList.toggle('hidden');
        icon.textContent = menu.classList.contains('hidden') ? 'menu' : 'close';
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href'))?.scrollIntoView({ behavior: 'smooth' });
        });
    });
    document.querySelectorAll('button, a').forEach(el => {
        el.addEventListener('mousedown', () => { el.classList.add('scale-95'); setTimeout(() => el.classList.remove('scale-95'), 150); });
    });
</script>
</body>
</html>