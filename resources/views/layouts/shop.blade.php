<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop') | Dimitrescu Sparepart</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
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
<body class="bg-background text-on-background font-body-md min-h-screen flex">
    @auth
        @if (Auth::user()->isCustomer())
            {{-- Sidebar for customers --}}
            <aside class="hidden md:flex h-screen w-64 left-0 sticky bg-surface-container-low border-r border-outline-variant/20 flex-col py-stack-md px-4 z-50">
                <div class="mb-stack-lg">
                    <a href="{{ route('customer.dashboard') }}">
                        <h1 class="font-headline-sm text-headline-sm text-primary mb-1">DIMITRESCU SPAREPART</h1>
                    </a>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center overflow-hidden border border-outline-variant/30">
                            @if (Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-on-primary font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-label-caps text-label-caps text-primary">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-on-surface-variant italic">Member</p>
                        </div>
                    </div>
                </div>
                <nav class="flex-1 space-y-1">
                    <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('customer.dashboard') }}">
                        <span class="material-symbols-outlined">dashboard</span>
                        Overview
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 bg-primary-container text-on-primary-container rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('shop') }}">
                        <span class="material-symbols-outlined">menu_book</span>
                        Catalog
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('bookings.index') }}">
                        <span class="material-symbols-outlined">build</span>
                        Service Booking
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('orders.index') }}">
                        <span class="material-symbols-outlined">history</span>
                        Transactions
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('cart.index') }}">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Cart
                    </a>
                </nav>
                <div class="mt-auto border-t border-outline-variant/10 pt-4 space-y-1">
                    <a href="{{ route('shop') }}">
                        <button class="w-full py-3 bg-primary text-on-primary font-bold text-sm uppercase tracking-widest rounded mb-4 active:opacity-80 transition-opacity">
                            New Order
                        </button>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 font-label-caps text-label-caps w-full">
                            <span class="material-symbols-outlined">logout</span>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>
        @endif
    @endauth

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col min-w-0">
        {{-- Top Header --}}
        <header class="w-full top-0 sticky bg-background border-b border-outline-variant/30 z-40">
            <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-base max-w-container-max mx-auto">
                <div class="flex items-center gap-gutter">
                    <div class="md:hidden flex items-center gap-3">
                        <button onclick="toggleMobileMenu()" class="text-primary">
                            <span class="material-symbols-outlined text-2xl">menu</span>
                        </button>
                        <a href="{{ route('shop') }}" class="font-headline-sm text-headline-sm text-primary">DIMITRESCU</a>
                    </div>
                    <nav class="hidden md:flex gap-8">
                        <a class="{{ request()->routeIs('shop') && !request('category') ? 'text-secondary border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary' }} font-body-md py-1 transition-colors duration-300" href="{{ route('shop') }}">All Products</a>
                        @foreach ($categories as $cat)
                            <a class="{{ request('category') == $cat->id ? 'text-secondary border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary' }} font-body-md py-1 transition-colors duration-300" href="{{ route('shop', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                        @endforeach
                    </nav>
                </div>
                <div class="flex items-center gap-6 flex-1 justify-end">
                    <form method="GET" action="{{ route('shop') }}" class="relative w-full max-w-md group">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if (request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-secondary transition-colors">search</span>
                        <input name="search" value="{{ request('search') }}" class="w-full bg-surface-container-low border-none rounded px-10 py-2 text-sm focus:ring-1 focus:ring-secondary placeholder:text-outline-variant" placeholder="Cari sparepart..." type="text">
                    </form>
                    <div class="flex items-center gap-4">
                        @auth
                            @if (Auth::user()->isCustomer())
                                <a href="{{ route('cart.index') }}">
                                    <button class="text-primary hover:text-secondary transition-colors duration-300 active:scale-95 duration-150">
                                        <span class="material-symbols-outlined">shopping_bag</span>
                                    </button>
                                </a>
                            @endif
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-shop').submit();"
                               class="text-primary hover:text-secondary transition-colors duration-300 active:scale-95 duration-150">
                                <span class="material-symbols-outlined">logout</span>
                            </a>
                            <form id="logout-shop" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
                        @else
                            <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-primary hover:text-secondary transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="font-label-caps text-label-caps bg-primary text-on-primary px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <section class="px-margin-mobile md:px-margin-desktop py-stack-md max-w-container-max mx-auto w-full">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">{{ session('error') }}</div>
            @endif

            @yield('content')
        </section>

        {{-- Pagination --}}
        <footer class="mt-auto px-margin-mobile md:px-margin-desktop py-stack-md flex items-center justify-between border-t border-outline-variant/10 max-w-container-max mx-auto w-full">
            <span class="font-technical-mono text-xs text-on-surface-variant">SHOWING {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} OF {{ $products->total() }} PRODUCTS</span>
            <div class="flex gap-2">
                @if ($products->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant opacity-50">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary transition-all">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>
                @endif

                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center border font-technical-mono text-xs transition-all
                        {{ $page == $products->currentPage() ? 'border-secondary bg-secondary text-on-primary' : 'border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary' }}">
                        {{ str_pad($page, 2, '0', STR_PAD_LEFT) }}
                    </a>
                @endforeach

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant hover:border-secondary hover:text-secondary transition-all">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center border border-outline-variant/30 text-on-surface-variant opacity-50">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </span>
                @endif
            </div>
        </footer>

        {{-- Site Footer with Social Media --}}
        <footer class="bg-primary-container border-t border-outline-variant/20">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-stack-lg">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-primary mb-2">DIMITRESCU SPAREPART</h3>
                        <p class="font-body-md text-sm text-on-primary-container leading-relaxed">
                            Penyedia sparepart otomotif berkualitas dengan jaminan produk asli dan terpercaya.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-label-caps text-label-caps text-secondary-fixed mb-4 uppercase tracking-widest">Ikuti Kami</h4>
                        <div class="flex flex-wrap gap-4">
                            <a href="https://www.instagram.com/fkrirhmn_al?igsh=N3RrYnB3YTBxdWt2" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg hover:bg-secondary hover:text-on-secondary transition-all duration-300 text-on-primary-container border border-outline-variant/10">
                                <span class="material-symbols-outlined text-sm">photo_camera</span>
                                <span class="font-label-caps text-label-caps text-xs">Instagram</span>
                            </a>
                            <a href="https://www.tiktok.com/@balystics_?_r=1&_d=eg1k64jamc313l&sec_uid=MS4wLjABAAAAFruXqRkxGJ1qqx1lXULbez_2ZdaWBf4oR8WeLX8YTxwpf4LE9ZxtEZhQl4a-6QKM&share_author_id=6513122799161802753&sharer_language=id&source=h5_t&u_code=cl4g2l9edi33el&timestamp=1783156653&user_id=6513122799161802753&sec_user_id=MS4wLjABAAAAFruXqRkxGJ1qqx1lXULbez_2ZdaWBf4oR8WeLX8YTxwpf4LE9ZxtEZhQl4a-6QKM&item_author_type=1&utm_source=copy&utm_campaign=client_share&utm_medium=android&share_iid=7653724152394942229&share_link_id=00a9bf04-4de0-47e5-9d5d-e7d907149706&share_app_id=1180&ugbiz_name=ACCOUNT&ug_btm=b8727%2Cb7360&social_share_type=5&enable_checksum=1" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg hover:bg-secondary hover:text-on-secondary transition-all duration-300 text-on-primary-container border border-outline-variant/10">
                                <span class="material-symbols-outlined text-sm">music_note</span>
                                <span class="font-label-caps text-label-caps text-xs">TikTok</span>
                            </a>
                            <a href="https://wa.me/+6289508761196" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg hover:bg-secondary hover:text-on-secondary transition-all duration-300 text-on-primary-container border border-outline-variant/10">
                                <span class="material-symbols-outlined text-sm">chat</span>
                                <span class="font-label-caps text-label-caps text-xs">WhatsApp</span>
                            </a>
                            <a href="mailto:hello@dimitrescu-sparepart.com" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg hover:bg-secondary hover:text-on-secondary transition-all duration-300 text-on-primary-container border border-outline-variant/10">
                                <span class="material-symbols-outlined text-sm">mail</span>
                                <span class="font-label-caps text-label-caps text-xs">Email</span>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-label-caps text-label-caps text-secondary-fixed mb-4 uppercase tracking-widest">Jam Operasional</h4>
                        <p class="font-body-md text-sm text-on-primary-container leading-relaxed">
                            Senin - Jumat: 08:00 - 18:00<br>
                            Sabtu: 08:00 - 15:00<br>
                            Minggu: Libur
                        </p>
                    </div>
                </div>
                <div class="mt-stack-lg pt-stack-md border-t border-on-primary-container/20 text-center">
                    <p class="font-technical-mono text-[10px] text-on-primary-container uppercase tracking-widest">
                        &copy; {{ date('Y') }} DIMITRESCU SPAREPART. ALL RIGHTS RESERVED.
                    </p>
                </div>
            </div>
        </footer>
    </main>

    {{-- Mobile Overlay Menu --}}
    @auth
        @if (Auth::user()->isCustomer())
        <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-50 hidden md:hidden" onclick="toggleMobileMenu()"></div>
        <aside id="mobile-sidebar" class="fixed top-0 left-0 h-full w-72 bg-surface-container-low z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col py-stack-md px-4">
            <div class="flex justify-between items-center mb-stack-lg px-2">
                <a href="{{ route('customer.dashboard') }}">
                    <h1 class="font-headline-sm text-headline-sm text-primary">DIMITRESCU SPAREPART</h1>
                </a>
                <button onclick="toggleMobileMenu()" class="text-primary">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center overflow-hidden border border-outline-variant/30">
                    @if (Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-on-primary font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    @endif
                </div>
                <div>
                    <p class="font-label-caps text-label-caps text-primary">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-on-surface-variant italic">Member</p>
                </div>
            </div>
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('customer.dashboard') }}" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">dashboard</span>
                    Overview
                </a>
                <a class="flex items-center gap-3 px-3 py-2 bg-primary-container text-on-primary-container rounded-lg font-bold transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('shop') }}" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">menu_book</span>
                    Catalog
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('bookings.index') }}" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">build</span>
                    Service Booking
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('orders.index') }}" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">history</span>
                    Transactions
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 transition-transform duration-200 hover:translate-x-1 cursor-pointer font-label-caps text-label-caps" href="{{ route('cart.index') }}" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Cart
                </a>
            </nav>
            <div class="mt-auto border-t border-outline-variant/10 pt-4 space-y-1">
                <a href="{{ route('shop') }}">
                    <button class="w-full py-3 bg-primary text-on-primary font-bold text-sm uppercase tracking-widest rounded mb-4 active:opacity-80 transition-opacity">
                        New Order
                    </button>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-variant/50 font-label-caps text-label-caps w-full">
                        <span class="material-symbols-outlined">logout</span>
                        Logout
                    </button>
                </form>
            </div>
        </aside>
        @endif
    @endauth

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

        document.addEventListener('DOMContentLoaded', () => {
            const productCards = document.querySelectorAll('.product-grid > div');
            productCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>
