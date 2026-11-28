<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Servis | Dimitrescu Sparepart</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&amp;family=Inter:wght@400;600;700&amp;family=Courier+Prime&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container": "#f0eee9",
                        "on-primary": "#ffffff",
                        "secondary-fixed": "#ffdea5",
                        "on-secondary-fixed-variant": "#5d4201",
                        "outline-variant": "#d2c4bc",
                        "on-tertiary": "#ffffff",
                        "outline": "#81756e",
                        "surface": "#fbf9f4",
                        "tertiary": "#1a1a1a",
                        "primary-fixed-dim": "#dec1af",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "primary": "#26170c",
                        "inverse-surface": "#30312e",
                        "on-primary-fixed": "#28180d",
                        "secondary-fixed-dim": "#e9c176",
                        "secondary-container": "#fed488",
                        "on-primary-container": "#ac9181",
                        "surface-container-high": "#eae8e3",
                        "on-background": "#1b1c19",
                        "error-container": "#ffdad6",
                        "on-surface": "#1b1c19",
                        "tertiary-fixed-dim": "#c8c6c5",
                        "on-tertiary-fixed-variant": "#474747",
                        "on-tertiary-container": "#989696",
                        "primary-container": "#3d2b1f",
                        "on-secondary-fixed": "#261900",
                        "inverse-on-surface": "#f2f1ec",
                        "on-surface-variant": "#4f453f",
                        "surface-variant": "#e4e2dd",
                        "surface-container-low": "#f5f3ee",
                        "surface-tint": "#705a4c",
                        "surface-bright": "#fbf9f4",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#dec1af",
                        "background": "#fbf9f4",
                        "on-secondary-container": "#785a1a",
                        "on-primary-fixed-variant": "#574335",
                        "on-tertiary-fixed": "#1b1c1c",
                        "primary-fixed": "#fbddca",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#775a19",
                        "tertiary-fixed": "#e4e2e1",
                        "surface-dim": "#dbdad5",
                        "tertiary-container": "#2f2f2f",
                        "surface-container-highest": "#e4e2dd",
                        "on-secondary": "#ffffff"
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
                        "margin-desktop": "40px",
                        "gutter": "24px",
                        "stack-md": "24px",
                        "container-max": "1280px",
                        "base": "8px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "technical-mono": ["Courier Prime", "monospace"],
                        "headline-md": ["Playfair Display", "serif"],
                        "display-lg": ["Playfair Display", "serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "headline-sm": ["Playfair Display", "serif"],
                        "label-caps": ["Inter", "sans-serif"],
                        "display-lg-mobile": ["Playfair Display", "serif"],
                        "body-lg": ["Inter", "sans-serif"]
                    },
                    "fontSize": {
                        "technical-mono": ["13px", {"lineHeight": "1.2", "fontWeight": "400"}],
                        "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                        "display-lg-mobile": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        .grain-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
            opacity: 0.03;
            background-image: url("https://www.transparenttextures.com/patterns/p6.png");
        }
        .editorial-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, #3d2b1f 10%, #3d2b1f 90%, transparent);
            opacity: 0.15;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md overflow-x-hidden">
<div class="grain-overlay"></div>

{{-- TopNavBar --}}
<header class="bg-surface border-b border-outline-variant/30 w-full top-0 sticky z-50">
    <div class="flex justify-between items-center h-20 px-margin-desktop max-w-container-max mx-auto">
        <div class="font-headline-md text-headline-md font-bold text-primary tracking-tight">
            Dimitrescu Sparepart
        </div>
        <nav class="hidden md:flex items-center space-x-gutter">
            <a class="text-on-surface-variant font-medium hover:text-secondary transition-colors duration-300" href="{{ route('shop') }}">Marketplace</a>
            <a class="text-primary font-bold border-b-2 border-secondary" href="{{ route('bookings.index') }}">Servis</a>
            <a class="text-on-surface-variant font-medium hover:text-secondary transition-colors duration-300" href="{{ route('orders.index') }}">Pesanan</a>
        </nav>
        <div class="flex items-center space-x-6">
            <a class="scale-95 active:opacity-80 transition-all" href="{{ route('cart.index') }}">
                <span class="material-symbols-outlined text-primary">shopping_bag</span>
            </a>
            <a class="scale-95 active:opacity-80 transition-all" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined text-primary">person</span>
            </a>
        </div>
    </div>
</header>

{{-- Flash Messages --}}
@if (session('success'))
    <div class="bg-secondary/10 border-b border-secondary/30 text-secondary px-margin-desktop py-4 text-sm max-w-container-max mx-auto">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="bg-error-container/10 border-b border-error/30 text-on-error-container px-margin-desktop py-4 text-sm max-w-container-max mx-auto">{{ session('error') }}</div>
@endif

{{-- Main Content --}}
<main class="min-h-[716px] flex flex-col items-center justify-center px-margin-mobile md:px-margin-desktop py-stack-lg relative">
    {{-- Technical Grid Background --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-5">
        <div class="grid grid-cols-12 h-full w-full max-w-container-max mx-auto">
            @for ($i = 0; $i < 12; $i++)
                <div class="border-l border-primary h-full"></div>
            @endfor
        </div>
    </div>

    @if ($garages->isEmpty())
        {{-- Empty State --}}
        <div class="max-w-2xl w-full text-center z-10 space-y-stack-md">
            <div class="relative inline-block mb-stack-sm">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full bg-surface-container-low flex items-center justify-center border border-outline-variant/30 relative overflow-hidden group">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary-container to-transparent"></div>
                    <span class="material-symbols-outlined text-[64px] md:text-[80px] text-primary/40 group-hover:scale-110 transition-transform duration-700" style="font-variation-settings: 'wght' 200;" id="mainIcon">precision_manufacturing</span>
                </div>
                <div class="absolute -bottom-2 -right-2 bg-secondary text-on-secondary px-3 py-1 font-technical-mono text-technical-mono rounded-sm shadow-sm">
                    REF: 00-VACANT
                </div>
            </div>

            <div class="space-y-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-2">Status Jaringan: Tidak Tersedia</p>
                <h1 class="font-headline-md text-headline-md text-primary">Belum Ada Bengkel Rekanan</h1>
                <div class="editorial-line max-w-[120px] mx-auto my-6"></div>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-lg mx-auto leading-relaxed">
                    Saat ini belum ada bengkel rekanan yang tersedia di wilayah Anda. Silakan cek kembali nanti atau hubungi layanan Specialist kami untuk bantuan lebih lanjut.
                </p>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-6 pt-stack-md">
                <a class="group flex items-center justify-center gap-2 bg-primary-container text-on-primary font-bold px-10 py-5 rounded-lg shadow-lg hover:bg-primary transition-all duration-300 w-full md:w-auto" href="{{ route('shop') }}">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    <span>Kembali ke Marketplace</span>
                </a>
                <a class="font-bold text-secondary border-2 border-secondary px-10 py-5 rounded-lg hover:bg-secondary/5 transition-all duration-300 w-full md:w-auto text-center" href="https://wa.me/{{ config('app.wa_number', '6280000000000') }}" target="_blank">
                    Hubungi Specialist
                </a>
            </div>

            <div class="pt-12">
                <div class="inline-flex items-center gap-3 px-4 py-2 border border-outline-variant/20 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
                    <span class="font-technical-mono text-technical-mono text-on-surface-variant">GEO-TRACKING: AKTIF</span>
                </div>
            </div>
        </div>
    @else
        {{-- Garage Listing --}}
        <div class="w-full max-w-container-max z-10">
            <header class="mb-stack-lg">
                <h1 class="font-headline-md text-headline-md text-primary mb-2">Service Booking</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Pilih bengkel rekanan untuk servis kendaraan Anda.</p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter mb-stack-lg" id="garage-list">
                @foreach ($garages as $garage)
                    <div class="garage-card bg-surface border border-outline-variant/20 rounded overflow-hidden group hover:border-secondary/50 transition-all duration-300"
                         data-lat="{{ $garage->latitude }}" data-lng="{{ $garage->longitude }}">
                        <div class="h-48 relative overflow-hidden">
                            @if ($garage->image)
                                <div class="h-full bg-cover bg-center" style="background-image: url('{{ $garage->image_url }}');"></div>
                            @else
                                <div class="h-full bg-surface-container-high flex items-center justify-center">
                                    <span class="material-symbols-outlined text-6xl text-outline-variant">precision_manufacturing</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3 flex gap-2">
                                <span class="distance-badge hidden px-2 py-1 bg-primary/80 text-on-primary text-[10px] font-bold rounded backdrop-blur-sm"></span>
                                <span class="px-2 py-1 bg-secondary/90 text-on-secondary text-[10px] font-bold uppercase tracking-widest rounded">Aktif</span>
                            </div>
                        </div>
                        <div class="p-stack-md space-y-4">
                            <div>
                                <h2 class="font-headline-sm text-headline-sm text-primary">{{ $garage->name }}</h2>
                                <p class="text-on-surface-variant font-body-md mt-1">Bengkel Rekanan</p>
                            </div>

                            <div class="space-y-3 border-t border-outline-variant/20 pt-4">
                                @if ($garage->address)
                                <div class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-secondary mt-0.5 text-sm">location_on</span>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-1">{{ $garage->address }}</p>
                                    @if ($garage->latitude && $garage->longitude)
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $garage->latitude }},{{ $garage->longitude }}&travelmode=driving"
                                       target="_blank"
                                       class="shrink-0 text-secondary hover:text-primary transition-colors flex items-center gap-1 text-xs font-bold uppercase"
                                       title="Lihat rute di Google Maps">
                                        <span class="material-symbols-outlined text-sm">directions</span>
                                        Rute
                                    </a>
                                    @endif
                                </div>
                                @endif
                                <div class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-secondary mt-0.5 text-sm">call</span>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $garage->phone) }}?text={{ urlencode('Halo, saya ingin booking servis di ' . $garage->name) }}"
                                       target="_blank"
                                       class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors">{{ $garage->phone }}</a>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $garage->phone) }}?text={{ urlencode('Halo, saya ingin booking servis di ' . $garage->name) }}"
                                   target="_blank"
                                   class="py-3 border border-secondary text-secondary font-label-caps text-label-caps flex items-center justify-center gap-2 hover:bg-secondary/5 active:scale-[0.98] transition-all rounded">
                                    <span class="material-symbols-outlined text-sm">chat</span>
                                    Chat WA
                                </a>
                                <button onclick="openBooking({{ $garage->id }}, '{{ $garage->name }}', '{{ preg_replace('/[^0-9]/', '', $garage->phone) }}')"
                                    class="py-3 bg-secondary text-on-secondary font-label-caps text-label-caps flex items-center justify-center gap-2 hover:bg-secondary/90 active:scale-[0.98] transition-all rounded">
                                    <span class="material-symbols-outlined text-sm">send</span>
                                    Booking
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Booking Modal --}}
        <div id="bookingModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30"
            onclick="if(event.target===this) this.classList.add('hidden')">
            <div class="bg-surface rounded shadow-xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center p-stack-md border-b border-outline-variant/10">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm font-bold text-primary">Booking Servis</h3>
                        <p id="modalGarageName" class="font-technical-mono text-technical-mono text-secondary mt-1"></p>
                    </div>
                    <button onclick="closeBookingModal()" class="text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('bookings.store') }}" class="p-stack-md space-y-4">
                    @csrf
                    <input type="hidden" name="partner_garage_id" id="partnerGarageId">

                    @if ($errors->any())
                        <div class="bg-error-container/30 border border-error/20 text-on-error-container px-4 py-3 rounded">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant">Jenis Servis</label>
                        <select name="service_type" class="w-full bg-transparent border-b-2 border-outline-variant focus:border-secondary focus:ring-0 py-2 font-body-md" required>
                            <option value="">Pilih servis...</option>
                            <option value="Servis Mesin">Servis Mesin</option>
                            <option value="Servis Kelistrikan">Servis Kelistrikan</option>
                            <option value="Servis AC">Servis AC</option>
                            <option value="Servis Transmisi">Servis Transmisi</option>
                            <option value="Servis Rem">Servis Rem</option>
                            <option value="Servis Suspensi">Servis Suspensi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant">Catatan (opsional)</label>
                        <textarea name="notes" class="w-full bg-transparent border-b-2 border-outline-variant focus:border-secondary focus:ring-0 py-2 font-body-md resize-none" placeholder="Deskripsi masalah atau kebutuhan..." rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-4 bg-secondary text-on-secondary font-label-caps text-label-caps flex justify-center items-center gap-3 hover:bg-secondary/90 active:scale-95 transition-all rounded">
                        <span class="material-symbols-outlined">send</span>
                        Booking via WhatsApp
                    </button>
                    <p class="text-center text-xs text-on-surface-variant">Kamu akan diarahkan ke WhatsApp bengkel untuk lanjut komunikasi.</p>
                </form>
            </div>
        </div>
    @endif
</main>

{{-- Footer --}}
<footer class="bg-primary text-on-primary w-full">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter px-margin-desktop py-stack-lg max-w-container-max mx-auto">
        <div class="space-y-6">
            <div class="font-headline-sm text-headline-sm text-secondary-fixed">Dimitrescu Sparepart</div>
            <p class="text-on-primary/70 max-w-xs">
                Sparepart premium dan layanan otomotif untuk penggemar sejati.
            </p>
        </div>
        <div class="space-y-4">
            <h4 class="font-label-caps text-label-caps uppercase text-secondary-fixed mb-4">Marketplace</h4>
            <ul class="space-y-3">
                <li><a class="text-on-primary/70 hover:text-secondary-fixed-dim transition-colors" href="{{ route('shop') }}">Semua Produk</a></li>
                <li><a class="text-on-primary/70 hover:text-secondary-fixed-dim transition-colors" href="{{ route('cart.index') }}">Keranjang</a></li>
                <li><a class="text-on-primary/70 hover:text-secondary-fixed-dim transition-colors" href="{{ route('orders.index') }}">Pesanan</a></li>
            </ul>
        </div>
        <div class="space-y-4">
            <h4 class="font-label-caps text-label-caps uppercase text-secondary-fixed mb-4">Bantuan</h4>
            <ul class="space-y-3">
                <li><a class="text-on-primary/70 hover:text-secondary-fixed-dim transition-colors" href="#">Ketentuan Layanan</a></li>
                <li><a class="text-on-primary/70 hover:text-secondary-fixed-dim transition-colors" href="#">Kebijakan Privasi</a></li>
            </ul>
        </div>
        <div class="space-y-6">
            <h4 class="font-label-caps text-label-caps uppercase text-secondary-fixed mb-4">Layanan</h4>
            <div class="p-4 border border-outline/20 rounded bg-white/5">
                <p class="font-technical-mono text-technical-mono mb-2">LINE LANGSUNG</p>
                <p class="font-headline-sm text-headline-sm text-secondary-fixed">+62 800 0000 0000</p>
            </div>
        </div>
    </div>
    <div class="border-t border-outline/20 px-margin-desktop py-8 max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="font-body-md text-body-md text-on-primary/70">
            &copy; {{ date('Y') }} Dimitrescu Sparepart. Hak cipta dilindungi. Grade Profesional.
        </div>
        <div class="flex gap-6">
            <span class="material-symbols-outlined text-secondary-fixed opacity-60">verified</span>
            <span class="material-symbols-outlined text-secondary-fixed opacity-60">workspace_premium</span>
        </div>
    </div>
</footer>

{{-- BottomNavBar (Mobile Only) --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-surface shadow-[0_-4px_12px_rgba(0,0,0,0.05)] h-16 flex items-center justify-around z-50 border-t border-outline-variant/10">
    <a class="flex flex-col items-center gap-1 text-on-surface-variant opacity-60" href="{{ route('shop') }}">
        <span class="material-symbols-outlined">home</span>
        <span class="text-[10px] font-bold uppercase">Beranda</span>
    </a>
    <a class="flex flex-col items-center gap-1 text-primary" href="{{ route('bookings.create') }}">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">explore</span>
        <span class="text-[10px] font-bold uppercase">Servis</span>
    </a>
    <a class="flex flex-col items-center gap-1 text-on-surface-variant opacity-60" href="{{ route('profile.edit') }}">
        <span class="material-symbols-outlined">settings</span>
        <span class="text-[10px] font-bold uppercase">Akun</span>
    </a>
</nav>

<script>
    function openBooking(id, name, phone) {
        document.getElementById('partnerGarageId').value = id;
        document.getElementById('modalGarageName').textContent = name + ' — ' + phone;
        document.getElementById('bookingModal').classList.remove('hidden');
    }
    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
    }

    function haversine(lat1, lng1, lat2, lng2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function sortGaragesByDistance(userLat, userLng) {
        const list = document.getElementById('garage-list');
        if (!list) return;
        const cards = Array.from(list.querySelectorAll('.garage-card'));
        cards.forEach(card => {
            const lat = parseFloat(card.dataset.lat);
            const lng = parseFloat(card.dataset.lng);
            if (!isNaN(lat) && !isNaN(lng)) {
                const dist = haversine(userLat, userLng, lat, lng);
                card.dataset.distance = dist;
                const badge = card.querySelector('.distance-badge');
                badge.textContent = (dist < 1 ? (dist * 1000).toFixed(0) + ' m' : dist.toFixed(1) + ' km');
                badge.classList.remove('hidden');
            }
        });
        cards.sort((a, b) => (parseFloat(a.dataset.distance) || Infinity) - (parseFloat(b.dataset.distance) || Infinity));
        cards.forEach(card => list.appendChild(card));
    }

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => sortGaragesByDistance(pos.coords.latitude, pos.coords.longitude),
            err => console.warn('Geolocation error:', err.message)
        );
    }

    // Micro-interaction for icon
    const iconContainer = document.querySelector('.group');
    if (iconContainer) {
        iconContainer.addEventListener('mousemove', (e) => {
            const { left, top, width, height } = iconContainer.getBoundingClientRect();
            const x = (e.clientX - left) / width;
            const y = (e.clientY - top) / height;
            const icon = iconContainer.querySelector('.material-symbols-outlined');
            icon.style.transform = `translate(${(x - 0.5) * 15}px, ${(y - 0.5) * 15}px) scale(1.1)`;
        });
        iconContainer.addEventListener('mouseleave', () => {
            const icon = iconContainer.querySelector('.material-symbols-outlined');
            icon.style.transform = `translate(0, 0) scale(1)`;
        });
    }
</script>
</body>
</html>
