<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Dimitrescu Sparepart</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .inner-glow-gold {
            box-shadow: inset 0 0 4px rgba(119, 90, 25, 0.2);
        }
        .specs-table tr:nth-child(even) {
            background-color: rgba(61, 43, 31, 0.05);
        }
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #fbf9f4;
        }
        ::-webkit-scrollbar-thumb {
            background: #d2c4bc;
            border-radius: 10px;
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary-container": "#989696",
                        "on-secondary-fixed": "#261900",
                        "inverse-on-surface": "#f2f1ec",
                        "on-primary-fixed": "#28180d",
                        "on-surface": "#1b1c19",
                        "on-secondary-container": "#785a1a",
                        "on-primary": "#ffffff",
                        "surface-tint": "#705a4c",
                        "inverse-surface": "#30312e",
                        "on-secondary": "#ffffff",
                        "surface-container": "#f0eee9",
                        "primary-fixed-dim": "#dec1af",
                        "outline": "#81756e",
                        "tertiary-fixed-dim": "#c8c6c5",
                        "surface-bright": "#fbf9f4",
                        "on-secondary-fixed-variant": "#5d4201",
                        "secondary-container": "#fed488",
                        "primary": "#26170c",
                        "primary-fixed": "#fbddca",
                        "surface-container-low": "#f5f3ee",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed": "#1b1c1c",
                        "error-container": "#ffdad6",
                        "on-background": "#1b1c19",
                        "surface-variant": "#e4e2dd",
                        "error": "#ba1a1a",
                        "primary-container": "#3d2b1f",
                        "inverse-primary": "#dec1af",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#dbdad5",
                        "on-tertiary-fixed-variant": "#474747",
                        "on-primary-fixed-variant": "#574335",
                        "outline-variant": "#d2c4bc",
                        "on-error-container": "#93000a",
                        "secondary": "#775a19",
                        "tertiary-container": "#2f2f2f",
                        "secondary-fixed-dim": "#e9c176",
                        "surface-container-highest": "#e4e2dd",
                        "background": "#fbf9f4",
                        "tertiary-fixed": "#e4e2e1",
                        "surface-container-high": "#eae8e3",
                        "secondary-fixed": "#ffdea5",
                        "on-surface-variant": "#4f453f",
                        "surface": "#fbf9f4",
                        "on-primary-container": "#ac9181",
                        "tertiary": "#1a1a1a",
                        "surface-container-lowest": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-sm": "12px",
                        "stack-lg": "48px",
                        "gutter": "24px",
                        "stack-md": "24px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "margin-desktop": "40px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "display-lg-mobile": ["Playfair Display", "serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "technical-mono": ["Courier Prime", "monospace"],
                        "headline-md": ["Playfair Display", "serif"],
                        "label-caps": ["Inter", "sans-serif"],
                        "headline-sm": ["Playfair Display", "serif"],
                        "display-lg": ["Playfair Display", "serif"],
                        "body-lg": ["Inter", "sans-serif"]
                    },
                    "fontSize": {
                        "display-lg-mobile": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "technical-mono": ["13px", {"lineHeight": "1.2", "fontWeight": "400"}],
                        "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                        "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-secondary-container selection:text-on-secondary-container">
    <div class="flex min-h-screen">
        <!-- SideNavBar -->
        <aside class="hidden md:flex h-screen w-64 left-0 fixed bg-surface-container-low dark:bg-tertiary-container border-r border-outline-variant/20 flex-col py-stack-md px-4 z-50">
            <div class="mb-10 px-2">
                <a href="{{ route('customer.dashboard') }}">
                    <h1 class="font-headline-sm text-headline-sm text-primary uppercase tracking-tighter">Dimitrescu Sparepart</h1>
                </a>
            </div>
            <div class="flex items-center gap-3 px-2 mb-8 group cursor-pointer">
                <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant/30 bg-primary flex items-center justify-center">
                    @if (Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-on-primary font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="overflow-hidden">
                    <p class="font-label-caps text-label-caps text-primary truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-widest">Member</p>
                </div>
            </div>
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-3 py-3 {{ request()->routeIs('customer.dashboard') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }} rounded-lg font-bold transition-transform duration-200 cursor-pointer" href="{{ route('customer.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-label-caps text-label-caps">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer {{ request()->routeIs('shop*') && !request()->routeIs('customer.dashboard') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }}" href="{{ route('shop') }}">
                    <span class="material-symbols-outlined">menu_book</span>
                    <span class="font-label-caps text-label-caps">Katalog</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer {{ request()->routeIs('bookings*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }}" href="{{ route('bookings.index') }}">
                    <span class="material-symbols-outlined">build</span>
                    <span class="font-label-caps text-label-caps">Booking Servis</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer {{ request()->routeIs('orders*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }}" href="{{ route('orders.index') }}">
                    <span class="material-symbols-outlined">history</span>
                    <span class="font-label-caps text-label-caps">Transaksi</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer {{ request()->routeIs('cart*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }}" href="{{ route('cart.index') }}">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    <span class="font-label-caps text-label-caps">Keranjang</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer {{ request()->routeIs('profile*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-variant/50' }}" href="{{ route('profile.edit') }}">
                    <span class="material-symbols-outlined">person</span>
                    <span class="font-label-caps text-label-caps">Profil</span>
                </a>
            </nav>
            <div class="mt-auto pt-6 space-y-1 border-t border-outline-variant/20">
                <a href="{{ route('shop') }}">
                    <button class="w-full py-3 mb-4 bg-primary text-on-primary font-bold text-label-caps rounded-lg active:opacity-80 transition-all">
                        PESAN SEKARANG
                    </button>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 rounded-lg transition-transform duration-200 hover:translate-x-1 cursor-pointer w-full">
                        <span class="material-symbols-outlined">logout</span>
                        <span class="font-label-caps text-label-caps">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 bg-background overflow-y-auto md:ml-64">
            <!-- Top Header -->
            <header class="w-full top-0 sticky bg-background border-b border-outline-variant/30 z-40">
                <div class="flex justify-between items-center px-margin-desktop py-base max-w-container-max mx-auto">
                    <div class="flex items-center gap-4 md:hidden">
                        <span class="material-symbols-outlined text-primary cursor-pointer" onclick="toggleMobileMenu()">menu</span>
                        <span class="font-display-lg text-headline-sm tracking-tight text-primary uppercase">Dimitrescu</span>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="hidden md:flex gap-8">
                            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors" href="{{ route('shop') }}">KATALOG</a>
                            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors" href="{{ route('bookings.index') }}">SERVIS</a>
                            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors" href="{{ route('orders.index') }}">RIWAYAT</a>
                        </div>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('cart.index') }}">
                                <button class="p-2 hover:bg-surface-variant/30 rounded-full transition-colors relative">
                                    <span class="material-symbols-outlined text-primary">shopping_bag</span>
                                    @php
                                        $cartBadge = Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->sum('quantity') : 0;
                                    @endphp
                                    @if ($cartBadge > 0)
                                        <span class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-secondary text-[10px] text-white font-bold">{{ $cartBadge > 9 ? '9+' : $cartBadge }}</span>
                                    @endif
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            @if (session('success'))
                <div class="px-margin-desktop max-w-container-max mx-auto">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="px-margin-desktop max-w-container-max mx-auto">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">{{ session('error') }}</div>
                </div>
            @endif

            @hasSection('fullwidth')
                @yield('fullwidth')
            @else
                <div class="px-margin-desktop py-stack-lg max-w-container-max mx-auto">
                    @yield('content')
                </div>
            @endif

            <!-- Footer -->
            <div class="px-margin-desktop pb-stack-lg max-w-container-max mx-auto">
                <div class="pt-8 border-t border-outline-variant/20 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 border border-secondary flex items-center justify-center rounded-lg">
                            <span class="material-symbols-outlined text-secondary text-sm" style="font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                        <div>
                            <p class="font-technical-mono text-[11px] leading-tight text-on-surface-variant">SPAREPART ORIGINAL<br/>KUALITAS TERJAMIN</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="text-on-surface-variant hover:text-secondary transition-colors">
                            <span class="material-symbols-outlined text-sm">photo_camera</span>
                        </a>
                        <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" class="text-on-surface-variant hover:text-secondary transition-colors">
                            <span class="material-symbols-outlined text-sm">music_note</span>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="text-on-surface-variant hover:text-secondary transition-colors">
                            <span class="material-symbols-outlined text-sm">chat</span>
                        </a>
                        <span class="w-px h-4 bg-outline-variant/30"></span>
                        <p class="font-technical-mono text-[10px] text-outline uppercase tracking-widest">&copy; {{ date('Y') }} DIMITRESCU SPAREPART.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Mobile Nav -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-surface border-t border-outline-variant/30 px-6 py-3 flex justify-between items-center z-50">
        <a class="flex flex-col items-center gap-1 {{ request()->routeIs('customer.dashboard') ? 'text-primary' : 'text-on-surface-variant' }}" href="{{ route('customer.dashboard') }}">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->routeIs('customer.dashboard') ? '1' : '0' }};">dashboard</span>
                            <span class="text-[10px] {{ request()->routeIs('customer.dashboard') ? 'font-bold' : '' }}">Beranda</span>
        </a>
        <a class="flex flex-col items-center gap-1 text-on-surface-variant" href="{{ route('shop') }}">
            <span class="material-symbols-outlined">menu_book</span>
            <span class="text-[10px]">Katalog</span>
        </a>
        <a class="flex flex-col items-center gap-1 text-on-surface-variant" href="{{ route('orders.index') }}">
            <span class="material-symbols-outlined">history</span>
            <span class="text-[10px]">Pesanan</span>
        </a>
        <a class="flex flex-col items-center gap-1 text-on-surface-variant relative" href="{{ route('cart.index') }}">
            <span class="material-symbols-outlined">shopping_cart</span>
            <span class="text-[10px]">Keranjang</span>
            @if (!empty($cartBadge) && $cartBadge > 0)
                <span class="absolute -top-1 -right-1 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-secondary text-[8px] text-white font-bold">{{ $cartBadge > 9 ? '9+' : $cartBadge }}</span>
            @endif
        </a>
    </nav>

    {{-- Mobile Overlay Menu --}}
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-50 hidden md:hidden" onclick="toggleMobileMenu()"></div>
    <aside id="mobile-sidebar" class="fixed top-0 left-0 h-full w-72 bg-surface-container-low z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col py-stack-md px-4">
        <div class="flex justify-between items-center mb-stack-lg px-2">
            <a href="{{ route('customer.dashboard') }}">
                <h1 class="font-headline-sm text-headline-sm text-primary uppercase tracking-tighter">Dimitrescu Sparepart</h1>
            </a>
            <button onclick="toggleMobileMenu()" class="text-primary">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="flex items-center gap-3 px-2 mb-8 group cursor-pointer">
            <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant/30 bg-primary flex items-center justify-center">
                @if (Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                @else
                    <span class="text-on-primary font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                @endif
            </div>
            <div class="overflow-hidden">
                <p class="font-label-caps text-label-caps text-primary truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-widest">Member</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('customer.dashboard') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-caps text-label-caps">Overview</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('shop') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">menu_book</span>
                <span class="font-label-caps text-label-caps">Catalog</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('bookings.index') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">build</span>
                <span class="font-label-caps text-label-caps">Service Booking</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('orders.index') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">history</span>
                <span class="font-label-caps text-label-caps">Transactions</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('cart.index') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span class="font-label-caps text-label-caps">Cart</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-3 rounded-lg font-bold transition-transform duration-200 cursor-pointer text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('profile.edit') }}" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined">person</span>
                <span class="font-label-caps text-label-caps">Profile</span>
            </a>
        </nav>
        <div class="mt-auto pt-6 space-y-1 border-t border-outline-variant/20">
            <a href="{{ route('shop') }}">
                <button class="w-full py-3 mb-4 bg-primary text-on-primary font-bold text-label-caps rounded-lg active:opacity-80 transition-all">
                    ORDER NOW
                </button>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 rounded-lg transition-transform duration-200 cursor-pointer w-full">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-caps text-label-caps">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <script>
        function toggleMobileMenu() {
            const overlay = document.getElementById('mobile-menu-overlay');
            const sidebar = document.getElementById('mobile-sidebar');
            if (!overlay || !sidebar) return;
            const isOpen = !sidebar.classList.contains('-translate-x-full');
            if (isOpen) {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        document.querySelectorAll('.group').forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.transform = 'translateY(-2px)';
            });
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'translateY(0)';
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
