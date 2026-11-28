<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') | DIMITRESCU SPAREPART</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "on-primary-container": "#ac9181", "tertiary-container": "#2f2f2f",
                    "on-surface-variant": "#4f453f", "outline-variant": "#d2c4bc",
                    "background": "#fbf9f4", "surface-variant": "#e4e2dd",
                    "on-background": "#1b1c19", "secondary-fixed-dim": "#e9c176",
                    "on-primary-fixed-variant": "#574335", "primary": "#26170c",
                    "primary-container": "#3d2b1f", "error": "#ba1a1a",
                    "primary-fixed": "#fbddca", "on-tertiary-fixed": "#1b1c1c",
                    "tertiary-fixed": "#e4e2e1", "secondary-container": "#fed488",
                    "on-primary": "#ffffff", "primary-fixed-dim": "#dec1af",
                    "on-tertiary-fixed-variant": "#474747", "on-primary-fixed": "#28180d",
                    "surface-container-lowest": "#ffffff", "surface-bright": "#fbf9f4",
                    "secondary": "#775a19", "on-secondary-fixed": "#261900",
                    "tertiary-fixed-dim": "#c8c6c5", "secondary-fixed": "#ffdea5",
                    "on-surface": "#1b1c19", "error-container": "#ffdad6",
                    "on-tertiary-container": "#989696", "surface-container-highest": "#e4e2dd",
                    "on-secondary": "#ffffff", "surface-container-high": "#eae8e3",
                    "inverse-surface": "#30312e", "inverse-on-surface": "#f2f1ec",
                    "surface-dim": "#dbdad5", "on-secondary-fixed-variant": "#5d4201",
                    "inverse-primary": "#dec1af", "surface": "#fbf9f4",
                    "tertiary": "#1a1a1a", "on-tertiary": "#ffffff",
                    "on-error": "#ffffff", "on-secondary-container": "#785a1a",
                    "on-error-container": "#93000a", "surface-tint": "#705a4c",
                    "surface-container-low": "#f5f3ee", "outline": "#81756e",
                    "surface-container": "#f0eee9"
                },
                borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
                spacing: { "stack-sm": "12px", "gutter": "24px", "stack-md": "24px", "stack-lg": "48px", "container-max": "1280px", "margin-desktop": "40px", "base": "8px", "margin-mobile": "16px" },
                fontFamily: { "label-caps": ["Inter", "sans-serif"], "body-lg": ["Inter", "sans-serif"], "display-lg-mobile": ["Playfair Display", "serif"], "body-md": ["Inter", "sans-serif"], "technical-mono": ["Courier Prime", "monospace"], "headline-md": ["Playfair Display", "serif"], "display-lg": ["Playfair Display", "serif"], "headline-sm": ["Playfair Display", "serif"] },
                fontSize: { "label-caps": ["12px", { lineHeight: "1", letterSpacing: "0.1em", fontWeight: "700" }], "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }], "display-lg-mobile": ["32px", { lineHeight: "1.2", fontWeight: "700" }], "body-md": ["16px", { lineHeight: "1.5", fontWeight: "400" }], "technical-mono": ["13px", { lineHeight: "1.2", fontWeight: "400" }], "headline-md": ["32px", { lineHeight: "1.3", fontWeight: "600" }], "display-lg": ["48px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "700" }], "headline-sm": ["24px", { lineHeight: "1.4", fontWeight: "600" }] }
            },
        },
    }
</script>
<style>
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #d2c4bc; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #81756e; }
    .modal-overlay { background-color: rgba(38, 23, 12, 0.4); backdrop-filter: blur(4px); }
    tr:nth-child(even) { background-color: rgba(61, 43, 31, 0.03); }
</style>
@stack('styles')
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen flex overflow-x-hidden">
<button id="sidebarToggle" class="fixed top-4 left-4 z-50 p-2 bg-surface border border-outline-variant/30 rounded shadow-md lg:hidden" onclick="toggleAdminSidebar()">
    <span class="material-symbols-outlined text-on-surface-variant">menu</span>
</button>

<div id="sidebarOverlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="toggleAdminSidebar()"></div>

<aside id="adminSidebar" class="fixed left-0 top-0 h-full w-64 bg-surface border-r border-outline-variant/10 flex flex-col py-stack-md px-margin-mobile z-40 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="mb-stack-lg">
        <h1 class="font-headline-md text-headline-md font-bold text-primary">DIMITRESCU</h1>
        <p class="font-label-caps text-label-caps text-on-surface-variant mt-2">Administrator</p>
    </div>
    <nav class="flex-1 space-y-2">
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-label-caps text-label-caps">Ringkasan</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.products*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.products') }}">
            <span class="material-symbols-outlined">inventory_2</span>
            <span class="font-label-caps text-label-caps">Inventaris</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.bengkel*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.bengkel.index') }}">
            <span class="material-symbols-outlined">precision_manufacturing</span>
            <span class="font-label-caps text-label-caps">Mitra Bengkel</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.orders*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.orders') }}">
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="font-label-caps text-label-caps">Pesanan</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.laporan*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.laporan') }}">
            <span class="material-symbols-outlined">analytics</span>
            <span class="font-label-caps text-label-caps">Laporan</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.categories*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.categories') }}">
            <span class="material-symbols-outlined">category</span>
            <span class="font-label-caps text-label-caps">Kategori</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.users*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.users') }}">
            <span class="material-symbols-outlined">group</span>
            <span class="font-label-caps text-label-caps">Pengguna</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.verifications*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.verifications') }}">
            <span class="material-symbols-outlined">verified_user</span>
            <span class="font-label-caps text-label-caps">Verifikasi</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('admin.bookings*') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('admin.bookings') }}">
            <span class="material-symbols-outlined">build</span>
            <span class="font-label-caps text-label-caps">Booking</span>
        </a>
        <a class="flex items-center gap-3 py-3 px-4 rounded text-on-surface-variant hover:bg-surface-container-low transition-colors duration-200 {{ request()->routeIs('profile.edit') ? 'font-bold text-secondary border-l-4 border-secondary bg-surface-container-low' : '' }}"
            href="{{ route('profile.edit') }}">
            <span class="material-symbols-outlined">account_circle</span>
            <span class="font-label-caps text-label-caps">Profil</span>
        </a>
    </nav>
    <div class="mt-auto pt-stack-md border-t border-outline-variant/10 space-y-2">
        <div class="flex items-center gap-3 px-4 mb-stack-sm">
            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container overflow-hidden">
                @if (Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                @else
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                @endif
            </div>
            <div>
                <p class="font-label-caps text-label-caps">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-on-surface-variant">Master Sistem</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 py-2 px-4 font-label-caps text-label-caps text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<main class="lg:ml-64 flex-1 flex flex-col min-h-screen">
    <header class="fixed top-0 right-0 w-full lg:w-[calc(100%-16rem)] z-40 bg-surface/80 backdrop-blur-md border-b border-outline-variant/10 flex justify-between items-center h-16 px-4 lg:px-gutter pl-14 lg:pl-gutter">
        <div class="flex items-center gap-gutter flex-1">
                            <span class="font-headline-sm text-headline-sm font-bold text-primary">@yield('page_title', 'Konsol Admin')</span>
            <div class="relative w-96 max-w-md hidden lg:block">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input class="w-full bg-surface-container-low border-none focus:ring-1 focus:ring-secondary pl-10 h-10 rounded text-sm" placeholder="Cari data..." type="text"/>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <nav class="hidden md:flex items-center gap-6">
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-all" href="{{ route('shop') }}">Toko</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-all" href="{{ route('admin.laporan') }}">Laporan</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-all" href="{{ route('admin.verifications') }}">Verifikasi</a>
            </nav>
            <div class="flex items-center gap-4 border-l border-outline-variant/20 pl-6">
                <button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors">notifications</button>
                <button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors">account_circle</button>
            </div>
        </div>
    </header>

    <section class="mt-16 p-4 lg:p-margin-desktop max-w-container-max mx-auto w-full flex-1 custom-scrollbar">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-3">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-3">
                <span class="material-symbols-outlined">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </section>

    <footer class="w-full py-base bg-surface border-t border-outline-variant/10 flex flex-col md:flex-row justify-between items-center px-4 lg:px-gutter mt-auto gap-2">
        <span class="font-technical-mono text-technical-mono text-on-surface-variant text-[11px]">&copy; {{ date('Y') }} DIMITRESCU SPAREPART. Akses Administrator.</span>
        <div class="flex gap-gutter">
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100" href="{{ route('shop') }}">Toko</a>
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100" href="#">Kebijakan Privasi</a>
            <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100" href="#">Audit Keamanan</a>
        </div>
    </footer>
</main>

@stack('scripts')
<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (!sidebar || !overlay) return;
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

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id$="Modal"]').forEach(m => {
                if (!m.classList.contains('hidden')) {
                    m.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('adminSidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (sidebar && overlay && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            }
        }
    });
</script>
</body>
</html>
