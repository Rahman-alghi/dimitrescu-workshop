<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Dashboard') | Dimitrescu Sparepart</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .grain-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            z-index: 50;
            opacity: 0.03;
            background-image: url("https://www.transparenttextures.com/patterns/p6-dark.png");
        }
        .report-card-active {
            border-left: 4px solid #775a19;
            background-color: #fbf9f4;
            transform: translateX(4px);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .chart-grid {
            background-image: linear-gradient(to right, rgba(129, 117, 110, 0.1) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(129, 117, 110, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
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
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },
                    spacing: {
                        "stack-sm": "12px",
                        "stack-lg": "48px",
                        gutter: "24px",
                        "stack-md": "24px",
                        base: "8px",
                        "margin-mobile": "16px",
                        "margin-desktop": "40px",
                        "container-max": "1280px"
                    },
                    fontFamily: {
                        "display-lg-mobile": ["Playfair Display", "serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "technical-mono": ["Courier Prime", "monospace"],
                        "headline-md": ["Playfair Display", "serif"],
                        "label-caps": ["Inter", "sans-serif"],
                        "headline-sm": ["Playfair Display", "serif"],
                        "display-lg": ["Playfair Display", "serif"],
                        "body-lg": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "display-lg-mobile": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
                        "body-md": ["16px", { lineHeight: "1.5", fontWeight: "400" }],
                        "technical-mono": ["13px", { lineHeight: "1.2", fontWeight: "400" }],
                        "headline-md": ["32px", { lineHeight: "1.3", fontWeight: "600" }],
                        "label-caps": ["12px", { lineHeight: "1", letterSpacing: "0.1em", fontWeight: "700" }],
                        "headline-sm": ["24px", { lineHeight: "1.4", fontWeight: "600" }],
                        "display-lg": ["48px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }]
                    }
                },
            },
        }
    </script>
    @stack('styles')
</head>
<body class="bg-surface text-on-surface font-body-md overflow-x-hidden">
<div class="grain-overlay"></div>

{{-- Side Navigation Shell --}}
{{-- Mobile menu toggle --}}
<button id="sidebarToggle" class="lg:hidden fixed top-4 left-4 z-50 p-2 bg-surface-container border border-outline-variant/30 rounded shadow-md" onclick="toggleSidebar()">
    <span class="material-symbols-outlined text-on-surface-variant">menu</span>
</button>

{{-- Mobile overlay --}}
<div id="sidebarOverlay" class="lg:hidden fixed inset-0 bg-black/40 z-30 hidden" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="fixed left-0 top-0 h-full z-40 bg-surface-container border-r border-outline-variant/20 w-64 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="p-6 flex flex-col gap-1">
        <div class="font-headline-sm text-headline-sm text-primary uppercase tracking-widest mb-4">DIMITRESCU</div>
        <div class="flex items-center gap-3 py-4 border-b border-outline-variant/10">
            <div class="w-10 h-10 rounded-full bg-primary-container overflow-hidden flex items-center justify-center text-on-primary font-bold uppercase">
                @if (Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                @else
                    {{ substr(Auth::user()->name, 0, 1) }}
                @endif
            </div>
            <div>
                <div class="font-label-caps text-label-caps text-primary">PEMILIK EKSEKUTIF</div>
                <div class="font-technical-mono text-technical-mono text-on-surface-variant">Level Akses 5</div>
            </div>
        </div>
    </div>
    <nav class="flex-1 px-2 py-4">
        <a class="flex items-center gap-3 px-4 py-3 rounded transition-all {{ request()->routeIs('owner.dashboard') ? 'bg-secondary-container/20 text-secondary border-l-4 border-secondary translate-x-1' : 'text-on-surface-variant hover:bg-surface-container-high' }}"
            href="{{ route('owner.dashboard') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-label-caps text-label-caps">Ringkasan</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded transition-all {{ request()->routeIs('owner.revenue') ? 'bg-secondary-container/20 text-secondary border-l-4 border-secondary translate-x-1' : 'text-on-surface-variant hover:bg-surface-container-high' }}"
            href="{{ route('owner.revenue') }}">
            <span class="material-symbols-outlined">payments</span>
            <span class="font-label-caps text-label-caps">Analisis Pendapatan</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded transition-all {{ request()->routeIs('owner.laporan') ? 'bg-secondary-container/20 text-secondary border-l-4 border-secondary translate-x-1' : 'text-on-surface-variant hover:bg-surface-container-high' }}"
            href="{{ route('owner.laporan') }}">
            <span class="material-symbols-outlined">description</span>
            <span class="font-label-caps text-label-caps">Arsip Laporan</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-high transition-all" href="{{ route('profile.edit') }}">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-label-caps text-label-caps">Pengaturan</span>
        </a>
    </nav>
    <div class="p-4 border-t border-outline-variant/10">
        <div class="mt-2 space-y-1">
            <a class="text-on-surface-variant hover:text-secondary px-4 py-2 flex items-center gap-3 text-xs uppercase tracking-widest transition-colors" href="{{ route('shop') }}">
                <span class="material-symbols-outlined text-[18px]">store</span> Tampilan Toko
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-on-surface-variant hover:text-secondary px-4 py-2 flex items-center gap-3 text-xs uppercase tracking-widest transition-colors w-full text-left">
                    <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Main Content Area --}}
<main class="lg:pl-64 min-h-screen flex flex-col pt-12 lg:pt-0">
    {{-- Top Bar --}}
    <header class="flex justify-between items-center w-full px-4 md:px-margin-desktop py-4 bg-surface border-b border-outline-variant/30 sticky top-0 z-30 pl-14 lg:pl-0">
        <div class="flex flex-col">
            <h1 class="font-headline-md text-headline-md text-primary">@yield('page_title', 'Dasbor Intelijen')</h1>
            @hasSection('page_subtitle')
                <p class="font-body-md text-on-surface-variant italic opacity-80">@yield('page_subtitle')</p>
            @endif
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden md:flex gap-4">
                <span class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors" onclick="window.print()">print</span>
                <span class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">notifications</span>
            </div>
            @yield('topbar_actions')
        </div>
    </header>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="mx-4 md:mx-margin-desktop mt-4 bg-secondary/10 border border-secondary/30 p-4 flex items-center gap-3">
            <span class="material-symbols-outlined text-secondary">check_circle</span>
            <p class="font-body-md text-body-md text-secondary">{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="mx-4 md:mx-margin-desktop mt-4 bg-error-container/10 border border-error/30 p-4 flex items-center gap-3">
            <span class="material-symbols-outlined text-error">error</span>
            <p class="font-body-md text-body-md text-error">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Page Content --}}
    <div class="flex-1 flex flex-col">
        @yield('content')
    </div>

    {{-- Global Footer --}}
    <footer class="mt-auto bg-surface-bright border-t border-outline-variant/10">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-4 md:px-margin-desktop py-8 max-w-container-max mx-auto gap-4">
            <div class="font-headline-sm text-headline-sm text-primary uppercase tracking-widest opacity-50">DIMITRESCU</div>
            <div class="font-technical-mono text-technical-mono text-on-surface-variant text-center md:text-left">
                &copy; {{ date('Y') }} DIMITRESCU SPAREPART — PRIVATE EXECUTIVE ACCESS
            </div>
            <div class="flex gap-6">
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors" href="#">Ketentuan Layanan</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors" href="#">Kebijakan Privasi</a>
                <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-secondary transition-colors" href="#">Log Audit</a>
            </div>
        </div>
    </footer>
</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.toggle('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('button').forEach(btn => {
            if (btn.innerText.includes('PDF')) {
                btn.addEventListener('click', () => {
                    console.log('Generating secure PDF archive...');
                    const orig = btn.innerHTML;
                    btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> MENGUNDUH...';
                    setTimeout(() => {
                        btn.innerHTML = '<span class="material-symbols-outlined">check</span> SIAP DIUNDUH';
                    }, 1500);
                });
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
