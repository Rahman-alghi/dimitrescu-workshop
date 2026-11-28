<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product->name }} | DIMITRESCU SPAREPART</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }
    .text-glow-gold {
        text-shadow: 0 0 10px rgba(119, 90, 25, 0.2);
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
<body class="bg-background text-on-background selection:bg-secondary/30">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-background border-b border-outline-variant/30">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
        <div class="flex items-center gap-2 md:gap-12">
            <button onclick="toggleShowMenu()" class="md:hidden p-2 hover:bg-surface-container rounded-full transition-colors">
                <span class="material-symbols-outlined text-primary" id="show-menu-icon">menu</span>
            </button>
            <a class="font-headline-md text-headline-md tracking-tighter text-primary text-sm md:text-base" href="{{ route('shop') }}">DIMITRESCU</a>
            <div class="hidden md:flex gap-8">
                <a class="font-label-caps text-label-caps text-secondary border-b-2 border-secondary pb-1" href="{{ route('shop') }}">Marketplace</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors duration-200" href="#">Jurnal</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors duration-200" href="{{ route('shop') }}">Katalog</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors duration-200" href="#">Tentang</a>
            </div>
        </div>
        <div class="flex items-center gap-2 md:gap-6">
            <div class="hidden md:flex items-center bg-surface-container-high px-4 py-2 rounded-lg">
                <span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
                <input class="bg-transparent border-none focus:ring-0 font-body-md text-on-surface w-48" placeholder="Cari sparepart..." type="text">
            </div>
            @auth
                @php
                    $dashboardUrl = match(Auth::user()->role) {
                        'admin' => route('admin.dashboard'),
                        'owner' => route('owner.dashboard'),
                        default => route('customer.dashboard'),
                    };
                @endphp
                <a href="{{ $dashboardUrl }}">
                    <button class="material-symbols-outlined text-on-surface hover:text-secondary transition-colors">dashboard</button>
                </a>
                <a href="{{ $dashboardUrl }}">
                    <button class="material-symbols-outlined text-on-surface hover:text-secondary transition-colors">account_circle</button>
                </a>
            @else
                <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-primary border border-primary px-3 md:px-4 py-2 rounded hover:bg-primary hover:text-on-primary transition-all text-sm">Masuk</a>
                <a href="{{ route('register') }}" class="font-label-caps text-label-caps bg-primary text-on-primary px-3 md:px-4 py-2 rounded hover:opacity-90 transition-opacity text-sm">Daftar</a>
            @endauth
        </div>
    </div>
    {{-- Mobile menu drawer --}}
    <div id="show-mobile-menu" class="md:hidden hidden bg-surface border-t border-outline-variant/10 px-margin-mobile py-4">
        <div class="flex flex-col gap-3">
            <a class="font-label-caps text-label-caps text-secondary py-2" href="{{ route('shop') }}">Marketplace</a>
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-2" href="#">Jurnal</a>
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-2" href="{{ route('shop') }}">Katalog</a>
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-2" href="#">Tentang</a>
        </div>
    </div>
</nav>

<main class="pt-24 pb-stack-lg">
    @if (session('success'))
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-6">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
        </div>
    @endif

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <!-- Hero Section / Product Header -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter items-start">
            <!-- Product Gallery -->
            <div class="md:col-span-7 space-y-stack-sm">
                <div class="aspect-[4/5] bg-surface-container-low border border-outline-variant/20 overflow-hidden relative group">
                    @if ($product->image)
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-outline">
                            <span class="material-symbols-outlined text-6xl">image</span>
                        </div>
                    @endif
                    @if ($product->stock > 0)
                        <div class="absolute top-6 left-6">
                            <div class="bg-surface/90 backdrop-blur-md border border-secondary px-4 py-2 flex items-center gap-2">
                                <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                                <span class="font-technical-mono text-technical-mono text-secondary uppercase tracking-widest">Tersedia</span>
                            </div>
                        </div>
                    @else
                        <div class="absolute inset-0 bg-primary/60 flex items-center justify-center">
                            <span class="bg-surface text-primary px-6 py-3 font-label-caps text-label-caps tracking-widest">STOK HABIS</span>
                        </div>
                    @endif
                </div>
                <div class="grid grid-cols-4 gap-2 md:gap-4">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="aspect-square bg-surface-variant/30 border border-outline-variant/10 cursor-pointer overflow-hidden">
                            @if ($product->image)
                                <img class="w-full h-full object-cover opacity-80 hover:opacity-100 transition-opacity" src="{{ $product->image_url }}" alt="{{ $product->name }} thumbnail {{ $i + 1 }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-outline">
                                    <span class="material-symbols-outlined">image</span>
                                </div>
                            @endif
                        </div>
                    @endfor
                    <div class="aspect-square bg-surface-variant/30 border border-outline-variant/10 cursor-pointer overflow-hidden relative flex items-center justify-center">
                        @if ($product->image)
                            <img class="w-full h-full object-cover blur-[2px] opacity-40" src="{{ $product->image_url }}" alt="{{ $product->name }} more">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-outline">
                                <span class="material-symbols-outlined opacity-40">image</span>
                            </div>
                        @endif
                        <span class="absolute font-label-caps text-label-caps text-primary">+3 Lihat Semua</span>
                    </div>
                </div>
            </div>

            <!-- Product Details Canvas -->
            <div class="md:col-span-5 sticky top-28 flex flex-col gap-stack-md">
                <div>
                    <span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">{{ $product->category->name ?? 'SPAREPART' }}</span>
                    <h1 class="font-display-lg text-display-lg text-primary mt-2">{{ $product->name }}</h1>
                    <div class="flex items-baseline gap-4 mt-4">
                        <span class="font-headline-sm text-headline-sm text-secondary font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="border-y border-outline-variant/20 py-6 space-y-4">
                    <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                        {{ $product->description ?? 'Sparepart kualitas premium dengan keaslian bersertifikat. Dirancang untuk performa dan ketahanan optimal.' }}
                    </p>
                    <div class="flex gap-3 flex-wrap">
                        <div class="px-3 py-1 bg-surface-container-high border border-outline-variant/30 rounded-full font-technical-mono text-technical-mono text-on-surface-variant">ID: #{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</div>
                        <div class="px-3 py-1 bg-surface-container-high border border-outline-variant/30 rounded-full font-technical-mono text-technical-mono text-on-surface-variant">STOK: {{ $product->stock }} unit</div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant">Pilih Varian</label>
                        <div class="flex gap-4">
                            <button class="w-12 h-12 rounded-full border-2 border-primary bg-[#B7B8B9] ring-2 ring-offset-2 ring-transparent transition-all"></button>
                            <button class="w-12 h-12 rounded-full border border-outline-variant/30 bg-[#2A3B4C] hover:ring-2 hover:ring-secondary/50 transition-all"></button>
                            <button class="w-12 h-12 rounded-full border border-outline-variant/30 bg-gradient-to-tr from-blue-400 to-purple-400 hover:ring-2 hover:ring-secondary/50 transition-all"></button>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 pt-4">
                        @auth
                            @if (Auth::user()->isCustomer())
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" {{ $product->stock < 1 ? 'disabled' : '' }}
                                        class="w-full bg-primary text-on-primary py-5 font-label-caps text-label-caps tracking-widest hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2 {{ $product->stock < 1 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        TAMBAH KE KERANJANG <span class="material-symbols-outlined">shopping_bag</span>
                                    </button>
                                </form>
                                <a href="{{ route('bookings.create') }}" class="w-full border-2 border-secondary text-secondary py-5 font-label-caps text-label-caps tracking-widest hover:bg-secondary/5 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                                    BELI &amp; BOOKING PASANG <span class="material-symbols-outlined">calendar_month</span>
                                </a>
                            @else
                                <a href="{{ route('shop') }}" class="w-full bg-primary text-on-primary py-5 font-label-caps text-label-caps tracking-widest hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                                    KEMBALI KE KATALOG <span class="material-symbols-outlined">arrow_back</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="w-full bg-primary text-on-primary py-5 font-label-caps text-label-caps tracking-widest hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                                MASUK UNTUK MEMBELI <span class="material-symbols-outlined">lock</span>
                            </a>
                            <a href="{{ route('register') }}" class="w-full border-2 border-secondary text-secondary py-5 font-label-caps text-label-caps tracking-widest hover:bg-secondary/5 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                                BUAT AKUN <span class="material-symbols-outlined">person_add</span>
                            </a>
                        @endauth
                    </div>
                    <p class="font-technical-mono text-technical-mono text-on-surface-variant text-center opacity-70">Pengiriman Global &amp; Kualitas Terjamin</p>
                </div>
                <div class="bg-surface-container border border-outline-variant/20 p-6 flex items-start gap-4">
                    <span class="material-symbols-outlined text-secondary text-3xl">verified</span>
                    <div>
                        <h4 class="font-label-caps text-label-caps text-primary">Keaslian Terjamin</h4>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Setiap produk dilengkapi sertifikat keaslian dan jaminan kualitas.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bento Content Section -->
        <div class="mt-stack-lg grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Specs Table -->
            <div class="md:col-span-2 bg-surface-container-low border border-outline-variant/20 p-stack-md">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-secondary">analytics</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary uppercase tracking-tighter">Spesifikasi Teknis</h2>
                </div>
                <table class="w-full border-collapse">
                    <tbody>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 font-label-caps text-label-caps text-on-surface-variant uppercase">Nama Produk</td>
                            <td class="py-4 font-technical-mono text-technical-mono text-right text-primary">{{ $product->name }}</td>
                        </tr>
                        <tr class="border-b border-outline-variant/20 bg-surface-variant/5">
                            <td class="py-4 font-label-caps text-label-caps text-on-surface-variant uppercase">Kategori</td>
                            <td class="py-4 font-technical-mono text-technical-mono text-right text-primary">{{ $product->category->name ?? 'SPAREPART' }}</td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 font-label-caps text-label-caps text-on-surface-variant uppercase">Harga</td>
                            <td class="py-4 font-technical-mono text-technical-mono text-right text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b border-outline-variant/20 bg-surface-variant/5">
                            <td class="py-4 font-label-caps text-label-caps text-on-surface-variant uppercase">Status Stok</td>
                            <td class="py-4 font-technical-mono text-technical-mono text-right text-primary">{{ $product->stock > 0 ? $product->stock . ' unit tersedia' : 'Stok Habis' }}</td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 font-label-caps text-label-caps text-on-surface-variant uppercase">Grade Kualitas</td>
                            <td class="py-4 font-technical-mono text-technical-mono text-right text-primary">Original Bersertifikat (Grade OEM)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Small Callout / Trust -->
            <div class="flex flex-col gap-gutter">
                <div class="bg-primary text-on-primary p-stack-md flex flex-col justify-between h-full relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="font-headline-sm text-headline-sm leading-tight">Kualitas Terjamin</h3>
                        <p class="font-body-md text-body-md mt-4 opacity-80">Setiap sparepart diperiksa secara teliti sebelum sampai ke rak kami.</p>
                    </div>
                    <div class="mt-8 relative z-10">
                        <span class="font-technical-mono text-technical-mono uppercase tracking-[0.2em] opacity-60">Est. 2024</span>
                    </div>
                    <div class="absolute -bottom-8 -right-8 opacity-10">
                        <span class="material-symbols-outlined text-[160px]">precision_manufacturing</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Provenance Story Section -->
        <div class="mt-stack-lg grid grid-cols-1 md:grid-cols-12 gap-gutter items-center">
            <div class="md:col-span-5 order-2 md:order-1">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-secondary">history_edu</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary uppercase tracking-tighter">Tentang Produk Ini</h2>
                </div>
                <div class="space-y-6">
                    <p class="font-body-lg text-body-lg text-on-surface-variant italic border-l-2 border-secondary pl-6">
                        {{ Str::limit($product->description ?? 'Produk kualitas premium dikurasi untuk pelanggan cerdas yang menginginkan yang terbaik.', 200) }}
                    </p>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        Bersumber dari produsen tepercaya, setiap produk melalui kontrol kualitas ketat untuk memastikan memenuhi standar tertinggi kami. Kami bertanggung jawab atas setiap produk yang kami jual.
                    </p>
                    <a class="inline-block font-label-caps text-label-caps text-primary border-b-2 border-primary pb-1 hover:text-secondary hover:border-secondary transition-all" href="#">Unduh Dokumen Produk (PDF)</a>
                </div>
            </div>
            <div class="md:col-span-7 order-1 md:order-2">
                @if ($product->image)
                    <div class="aspect-video relative overflow-hidden">
                        <img class="w-full h-full object-cover grayscale contrast-125" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        <div class="absolute inset-0 bg-primary/20 mix-blend-overlay"></div>
                    </div>
                @else
                    <div class="aspect-video bg-surface-container-low border border-outline-variant/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-6xl text-outline">image</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if ($related->isNotEmpty())
            <div class="mt-stack-lg pt-stack-lg border-t border-outline-variant/30">
                <div class="flex justify-between items-end mb-10">
                    <div>
                        <span class="font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em]">Curation</span>
                        <h2 class="font-headline-md text-headline-md text-primary mt-2">Produk Terkait</h2>
                    </div>
                    <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-all" href="{{ route('shop') }}">Lihat Semua →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-gutter">
                    @foreach ($related as $rel)
                        <a href="{{ route('shop.show', $rel) }}" class="group cursor-pointer">
                            <div class="aspect-[3/4] bg-surface-container-low border border-outline-variant/10 overflow-hidden mb-4">
                                @if ($rel->image)
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-outline bg-surface-variant/20">
                                        <span class="material-symbols-outlined text-3xl">image</span>
                                    </div>
                                @endif
                            </div>
                            <span class="font-label-caps text-label-caps text-on-surface-variant text-[10px] uppercase">{{ $rel->category->name ?? 'SPAREPART' }}</span>
                            <h3 class="font-headline-sm text-[18px] text-primary mt-1 group-hover:text-secondary transition-colors">{{ $rel->name }}</h3>
                            <p class="font-body-md text-body-md text-secondary mt-1 font-bold">Rp {{ number_format($rel->price, 0, ',', '.') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</main>

<!-- Footer -->
<footer class="w-full py-stack-lg bg-tertiary text-on-tertiary">
    <div class="flex flex-col items-center gap-stack-md px-margin-desktop text-center max-w-container-max mx-auto">
        <a href="{{ route('shop') }}">
            <h2 class="font-headline-sm text-headline-sm text-on-tertiary tracking-tighter hover:text-secondary transition-colors">DIMITRESCU SPAREPART</h2>
        </a>
        <div class="flex flex-wrap justify-center gap-8">
            <a class="font-body-md text-body-md text-on-tertiary/70 hover:text-on-tertiary transition-colors" href="{{ route('shop') }}">Marketplace</a>
            <a class="font-body-md text-body-md text-on-tertiary/70 hover:text-on-tertiary transition-colors" href="#">Kebijakan Privasi</a>
            <a class="font-body-md text-body-md text-on-tertiary/70 hover:text-on-tertiary transition-colors" href="#">Ketentuan Layanan</a>
            <a class="font-body-md text-body-md text-on-tertiary/70 hover:text-on-tertiary transition-colors" href="#">Jaminan Kualitas</a>
            <a class="font-body-md text-body-md text-on-tertiary/70 hover:text-on-tertiary transition-colors" href="#">Pengiriman Global</a>
        </div>
        <p class="font-label-caps text-label-caps text-on-tertiary/50 mt-4 tracking-widest uppercase">
            &copy; {{ date('Y') }} DIMITRESCU SPAREPART. KUALITAS TERJAMIN, KEASLIAN TERPECAYA.
        </p>
    </div>
</footer>

<!-- Interaction Script -->
<script>
    function toggleShowMenu() {
        const menu = document.getElementById('show-mobile-menu');
        const icon = document.getElementById('show-menu-icon');
        menu.classList.toggle('hidden');
        icon.textContent = menu.classList.contains('hidden') ? 'menu' : 'close';
    }

    document.querySelectorAll('button, a').forEach(el => {
        el.addEventListener('mousedown', () => {
            el.classList.add('scale-95');
            setTimeout(() => el.classList.remove('scale-95'), 150);
        });
    });

    // Image thumbnail click swap
    document.querySelectorAll('.grid.grid-cols-4 .aspect-square').forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            const heroImg = document.querySelector('.aspect-\\[4\\/5\\] img');
            if (heroImg && this.querySelector('img')) {
                const src = this.querySelector('img').src;
                heroImg.src = src;
                // Update active state
                document.querySelectorAll('.grid.grid-cols-4 .aspect-square').forEach(t => {
                    t.querySelector('img')?.classList.remove('opacity-100');
                    t.querySelector('img')?.classList.add('opacity-80');
                });
                this.querySelector('img')?.classList.remove('opacity-80');
                this.querySelector('img')?.classList.add('opacity-100');
            }
        });
    });
</script>
</body>
</html>