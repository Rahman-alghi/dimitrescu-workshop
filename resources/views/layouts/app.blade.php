<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Dimitrescu Sparepart'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-body-md antialiased">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('shop') }}" class="font-bold text-xl text-gray-800">Dimitrescu Sparepart</a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('shop') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2">Toko</a>
                        @auth
                            @if (Auth::user()->isCustomer())
                                <a href="{{ route('customer.dashboard') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2">Dashboard</a>
                                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2">Keranjang</a>
                                <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2">Pesanan</a>
                                <a href="{{ route('bookings.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2">Pemesanan Servis</a>
                            @endif
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 px-3 py-2 font-medium">Panel Admin</a>
                            @endif
                            @if (Auth::user()->isOwner())
                                <a href="{{ route('owner.dashboard') }}" class="text-green-600 hover:text-green-800 px-3 py-2 font-medium">Laporan Owner</a>
                            @endif
                        @endauth
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="text-sm text-gray-500 hover:text-gray-900">{{ Auth::user()->name }}</a>
                        <a href="{{ route('profile.edit') }}" class="text-gray-500 hover:text-gray-900 ml-2" title="Profil">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
