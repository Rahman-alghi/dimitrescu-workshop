@extends('layouts.customer')

@section('title', 'Service Booking')
...


@section('fullwidth')
<div class="flex-1 flex flex-col overflow-hidden" style="height: calc(100vh - 73px);">
    {{-- Top Header --}}
    <header class="w-full bg-background flex justify-between items-center px-margin-desktop py-base max-w-container-max mx-auto border-b border-outline-variant/30 shrink-0">
        
        <div class="flex items-center gap-4">
            <form method="GET" action="{{ route('bookings.index') }}" class="relative hidden sm:block">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input name="search" value="{{ request('search') }}" class="bg-surface-container-low border-none rounded-full px-4 py-2 text-body-md focus:ring-1 focus:ring-secondary w-64 transition-all" placeholder="Cari booking..." type="text">
                <span class="material-symbols-outlined absolute right-3 top-2 text-on-surface-variant">search</span>
            </form>
        </div>
    </header>

    {{-- Split Layout --}}
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden">
        {{-- Left: Booking List --}}
        <section class="w-full md:w-1/2 lg:w-2/5 h-full flex flex-col bg-surface border-r border-outline-variant/20 overflow-y-auto">
            <div class="p-margin-desktop pb-stack-sm sticky top-0 bg-surface z-10">
                <p class="font-label-caps text-label-caps text-secondary mb-2">BOOKING SERVIS</p>
                <h2 class="font-headline-sm text-headline-sm text-primary">Booking Saya</h2>
                <p class="font-body-md text-on-surface-variant mt-2">Kelola booking service kendaraan Anda.</p>

                {{-- Filter Tabs --}}
                <div class="flex gap-2 mt-4 overflow-x-auto">
                    <a href="{{ route('bookings.index') }}">
                        <button type="button" class="px-3 py-1 text-xs font-bold rounded transition-colors whitespace-nowrap {{ !request('status') ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Semua</button>
                    </a>
                    <a href="{{ route('bookings.index', ['status' => 'pending']) }}">
                        <button type="button" class="px-3 py-1 text-xs font-bold rounded transition-colors whitespace-nowrap {{ request('status') === 'pending' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Menunggu</button>
                    </a>
                    <a href="{{ route('bookings.index', ['status' => 'confirmed']) }}">
                        <button type="button" class="px-3 py-1 text-xs font-bold rounded transition-colors whitespace-nowrap {{ request('status') === 'confirmed' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Dikonfirmasi</button>
                    </a>
                    <a href="{{ route('bookings.index', ['status' => 'completed']) }}">
                        <button type="button" class="px-3 py-1 text-xs font-bold rounded transition-colors whitespace-nowrap {{ request('status') === 'completed' ? 'bg-primary text-on-primary' : 'border border-outline text-on-surface-variant hover:bg-surface-variant/50' }}">Selesai</button>
                    </a>
                </div>
            </div>

            <div class="px-margin-desktop space-y-stack-md pb-margin-desktop">
                @if ($bookings->isEmpty())
                    <div class="p-8 text-center">
                        <span class="material-symbols-outlined text-4xl text-outline mb-2">build</span>
                        <p class="text-on-surface-variant">Belum ada booking.</p>
                        <a href="{{ route('bookings.create') }}" class="inline-block mt-4 bg-primary text-on-primary px-6 py-2 rounded-lg font-bold text-sm">Booking Sekarang</a>
                    </div>
                @else
                    @foreach ($bookings as $booking)
                        <div class="p-4 bg-white border border-on-surface/10 hover:shadow-lg transition-shadow group relative cursor-pointer" onclick="window.location='{{ route('bookings.create') }}'">
                            <div class="flex justify-between items-start mb-2">
                                <span class="font-technical-mono text-secondary">#BK-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <span class="font-technical-mono text-[11px] px-2 py-0.5 rounded
                                    @if ($booking->status === 'pending') bg-amber-100 text-amber-800
                                    @elseif ($booking->status === 'confirmed') bg-blue-100 text-blue-800
                                    @elseif ($booking->status === 'completed') bg-green-100 text-green-800
                                    @elseif ($booking->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-surface-container-high text-on-surface-variant
                                    @endif">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </div>
                            <h3 class="font-headline-sm text-primary text-[20px] mb-1">{{ $booking->service_type }}</h3>
                            @if ($booking->garage)
                                <p class="font-technical-mono text-secondary text-xs mb-1">{{ $booking->garage->name }}</p>
                            @endif
                            <p class="font-body-md text-on-surface-variant text-sm mb-3">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}{{ $booking->booking_time ? ' · ' . $booking->booking_time : '' }}</p>
                            @if ($booking->notes)
                                <p class="font-body-md text-on-surface-variant text-xs mb-3 italic">"{{ $booking->notes }}"</p>
                            @endif
                            <div class="flex items-center gap-1 mb-4">
                                @for ($i = 0; $i < 5; $i++)
                                    <span class="material-symbols-outlined text-secondary text-sm {{ $i < 4 ? 'fill-icon' : '' }}" style="font-variation-settings: 'FILL' {{ $i < 4 ? 1 : 0 }};">star</span>
                                @endfor
                                <span class="font-technical-mono text-xs text-on-surface-variant ml-2">Booking ke-{{ $loop->iteration }}</span>
                            </div>
                            @if ($booking->status === 'pending')
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-3 border-2 border-red-400 text-red-500 font-label-caps text-label-caps hover:bg-red-500 hover:text-white transition-all rounded">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <div class="w-full py-3 border-2 border-secondary/30 text-on-surface-variant font-label-caps text-label-caps text-center rounded cursor-default">
                                    {{ $booking->status === 'completed' ? 'Selesai' : ($booking->status === 'confirmed' ? 'Dikonfirmasi' : ($booking->status === 'cancelled' ? 'Dibatalkan' : '')) }}
                                </div>
                            @endif
                        </div>
                    @endforeach

                    {{-- Pagination --}}
                    <div class="pt-4 flex justify-between items-center">
                        <p class="font-label-caps text-[10px] text-on-surface-variant tracking-widest">{{ $bookings->firstItem() ?? 0 }}-{{ $bookings->lastItem() ?? 0 }} of {{ $bookings->total() }}</p>
                        <div class="flex gap-1">
                            @if ($bookings->onFirstPage())
                                <span class="p-1 border border-outline-variant/30 text-on-surface-variant opacity-30 rounded"><span class="material-symbols-outlined text-sm">chevron_left</span></span>
                            @else
                                <a href="{{ $bookings->previousPageUrl() }}" class="p-1 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-low rounded"><span class="material-symbols-outlined text-sm">chevron_left</span></a>
                            @endif
                            @foreach ($bookings->getUrlRange(max(1, $bookings->currentPage() - 2), min($bookings->lastPage(), $bookings->currentPage() + 2)) as $page => $url)
                                <a href="{{ $url }}" class="px-2 py-1 text-xs font-bold rounded {{ $page == $bookings->currentPage() ? 'bg-primary text-on-primary' : 'hover:bg-surface-container-low text-on-surface-variant' }}">{{ $page }}</a>
                            @endforeach
                            @if ($bookings->hasMorePages())
                                <a href="{{ $bookings->nextPageUrl() }}" class="p-1 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-low rounded"><span class="material-symbols-outlined text-sm">chevron_right</span></a>
                            @else
                                <span class="p-1 border border-outline-variant/30 text-on-surface-variant opacity-30 rounded"><span class="material-symbols-outlined text-sm">chevron_right</span></span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Right: Info Panel --}}
        <section class="hidden md:flex flex-1 relative bg-surface-container flex-col items-center justify-center p-8">
            <div class="max-w-md text-center">
                <span class="material-symbols-outlined text-6xl text-secondary mb-4" style="font-variation-settings: 'FILL' 1;">build_circle</span>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Layanan Service</h3>
                <p class="font-body-md text-on-surface-variant mb-6">Booking service kendaraan Anda dengan mudah. Kami menyediakan berbagai layanan perbaikan dan perawatan.</p>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-primary-container p-4 rounded-lg">
                        <p class="font-label-caps text-label-caps text-on-primary-container">Total Booking</p>
                        <p class="font-headline-md text-headline-md text-primary mt-1">{{ $totalBookings }}</p>
                    </div>
                    <div class="bg-amber-50 p-4 rounded-lg border border-amber-200">
                        <p class="font-label-caps text-label-caps text-amber-800">Aktif</p>
                        <p class="font-headline-md text-headline-md text-amber-900 mt-1">{{ $activeBookings }}</p>
                    </div>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant/20 p-6 rounded-lg text-left">
                    <h4 class="font-label-caps text-label-caps text-primary mb-3">JENIS LAYANAN</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                            Servis Mesin
                        </li>
                        <li class="flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                            Servis Kelistrikan
                        </li>
                        <li class="flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                            Servis AC
                        </li>
                        <li class="flex items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                            Servis Transmisi & Rem
                        </li>
                    </ul>
                </div>

                <a href="{{ route('bookings.create') }}">
                    <button class="mt-6 w-full bg-primary text-on-primary font-label-caps text-label-caps py-4 rounded-lg hover:opacity-90 transition-all">
                        BUAT BOOKING BARU
                    </button>
                </a>
            </div>
        </section>
    </div>
</div>

<script>
    document.querySelectorAll('.cursor-pointer').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-2px)';
            card.style.transition = 'transform 0.2s ease-out';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
</script>
@endsection
