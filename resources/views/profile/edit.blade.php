@extends('layouts.customer')

@section('title', 'Profil')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Page Header --}}
    <header class="mb-stack-lg flex flex-col md:flex-row md:items-end md:justify-between gap-gutter">
        <div>
            <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-2">Profil Member</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Kelola informasi akun dan preferensi Anda.</p>
        </div>
        <div class="flex flex-col items-end">
            <span class="font-technical-mono text-technical-mono text-secondary px-3 py-1 bg-secondary-container/30 border border-secondary/20 mb-1">{{ strtoupper($user->role) }}</span>
            <span class="font-technical-mono text-technical-mono text-on-tertiary-container">SINCE: {{ strtoupper($user->created_at->format('F Y')) }}</span>
        </div>
    </header>

    {{-- Profile Grid --}}
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        {{-- Left: Avatar & Stats --}}
        <div class="lg:col-span-4 space-y-gutter">
            <div class="bg-surface-bright border border-outline-variant/30 p-base flex flex-col items-center text-center">
                <div class="relative group w-48 h-48 mb-stack-md">
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-surface-container shadow-sm transition-transform duration-500 group-hover:scale-105 bg-primary flex items-center justify-center">
                        @if ($user->avatar)
                            <img src="{{ $user->avatar_url }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-on-primary font-bold text-6xl">{{ substr($user->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <label for="avatar" class="absolute inset-0 rounded-full bg-black/0 group-hover:bg-black/40 transition-colors cursor-pointer flex items-center justify-center">
                        <span class="material-symbols-outlined text-white opacity-0 group-hover:opacity-100 transition-opacity text-4xl">camera_alt</span>
                    </label>
                    <input type="file" name="avatar" id="avatar" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewAvatar(event)">
                </div>
                @if ($user->avatar)
                    <label class="flex items-center justify-center gap-2 text-xs text-error cursor-pointer hover:underline mt-1">
                        <input type="checkbox" name="remove_avatar" value="1" class="rounded border-error/50 text-error focus:ring-error/30">
                        Hapus foto
                    </label>
                @endif
                @error('avatar') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                <h2 class="font-headline-sm text-headline-sm text-primary">{{ $user->name }}</h2>
                <p class="font-technical-mono text-technical-mono text-secondary uppercase tracking-widest mt-1">{{ ucfirst($user->role) }} {{ $user->isAdmin() ? 'Admin' : ($user->isOwner() ? 'Owner' : 'Member') }}</p>
                <div class="w-full mt-stack-md pt-stack-md border-t border-outline-variant/20 grid grid-cols-2 gap-4">
                    <div class="text-left">
                        <span class="font-label-caps text-label-caps text-on-surface-variant block mb-1">Pesanan</span>
                        <span class="font-headline-sm text-headline-sm text-primary">{{ $totalOrders }}</span>
                    </div>
                    <div class="text-left">
                        <span class="font-label-caps text-label-caps text-on-surface-variant block mb-1">Bergabung</span>
                        <span class="font-headline-sm text-headline-sm text-primary">{{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Role Card --}}
            <div class="relative bg-primary-container p-stack-md rounded-xl overflow-hidden aspect-[1.6/1] text-on-primary-container flex flex-col justify-between">
                <div class="absolute -right-4 -top-4 opacity-10">
                    <span class="material-symbols-outlined text-[120px]">workspace_premium</span>
                </div>
                <div class="flex justify-between items-start">
                    <span class="font-technical-mono text-technical-mono uppercase tracking-tighter">Dimitrescu Sparepart</span>
                    <span class="material-symbols-outlined">contactless</span>
                </div>
                <div class="z-10">
                    <span class="font-technical-mono text-technical-mono block mb-1 opacity-60">{{ strtoupper($user->role) }} ACCESS</span>
                    <span class="font-headline-sm text-headline-sm text-primary-fixed-dim block">{{ strtoupper($user->name) }}</span>
                </div>
            </div>
        </div>

        {{-- Right: Form --}}
        <div class="lg:col-span-8 space-y-stack-md">

            <div class="bg-surface-container-low border border-outline-variant/30 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/30 pb-4">Informasi Pribadi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="name">Nama Lengkap</label>
                        <input name="name" id="name" type="text" value="{{ old('name', $user->name) }}"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300 @error('name') border-error @enderror">
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="email">Email</label>
                        <input name="email" id="email" type="email" value="{{ old('email', $user->email) }}"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300 @error('email') border-error @enderror">
                        @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="phone">No. Telepon</label>
                        <input name="phone" id="phone" type="tel" value="{{ old('phone', $user->phone) }}"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300">
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-low border border-outline-variant/30 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/30 pb-4">Alamat</h3>
                <div class="flex flex-col space-y-base">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="address">Alamat</label>
                    <textarea name="address" id="address" rows="3"
                        class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300 resize-none">{{ old('address', $user->address) }}</textarea>
                </div>
            </div>

            <div class="bg-surface-container-low border border-outline-variant/30 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/30 pb-4">Ganti Password</h3>
                <p class="text-sm text-on-surface-variant mb-4">Kosongkan jika tidak ingin mengganti password.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="current_password">Password Saat Ini</label>
                        <input name="current_password" id="current_password" type="password"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300 @error('current_password') border-error @enderror">
                        @error('current_password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="new_password">Password Baru</label>
                        <input name="new_password" id="new_password" type="password"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300 @error('new_password') border-error @enderror">
                        @error('new_password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col space-y-base">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="new_password_confirmation">Konfirmasi Password Baru</label>
                        <input name="new_password_confirmation" id="new_password_confirmation" type="password"
                            class="bg-transparent border-b-2 border-outline focus:border-secondary border-t-0 border-x-0 px-0 py-2 text-body-lg focus:ring-0 transition-colors duration-300">
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-gutter pt-stack-md">
                <div></div>
                <div class="flex space-x-gutter w-full sm:w-auto">
                    <a href="{{ url()->previous() }}">
                        <button type="button" class="flex-1 sm:flex-none px-gutter py-3 border-2 border-secondary text-secondary font-bold font-label-caps text-label-caps tracking-widest uppercase hover:bg-secondary/5 transition-colors">
                            Batal
                        </button>
                    </a>
                    <button type="submit" class="flex-1 sm:flex-none px-gutter py-3 bg-primary text-white font-bold font-label-caps text-label-caps tracking-widest uppercase hover:bg-primary-container transition-all active:scale-[0.98]">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
    </form>

    {{-- Trust Section --}}
    <div class="mt-stack-lg border-t border-outline-variant/30 pt-stack-md grid grid-cols-1 md:grid-cols-3 gap-gutter opacity-60 grayscale hover:grayscale-0 transition-all duration-700">
        <div class="flex items-center space-x-3">
            <span class="material-symbols-outlined text-3xl">verified_user</span>
            <div>
                <p class="font-label-caps text-[10px] uppercase">Enkripsi Data</p>
                <p class="font-technical-mono text-xs">AMAN AES-256</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <span class="material-symbols-outlined text-3xl">policy</span>
            <div>
                <p class="font-label-caps text-[10px] uppercase">Privasi Terjaga</p>
                <p class="font-technical-mono text-xs">DATA TERPROTEKSI</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <span class="material-symbols-outlined text-3xl">history_edu</span>
            <div>
                <p class="font-label-caps text-[10px] uppercase">Garansi Layanan</p>
                <p class="font-technical-mono text-xs">KEPUASAN PELANGGAN</p>
            </div>
        </div>
    </div>
</div>

<script>
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const container = event.target.closest('.relative.group');
            const img = container.querySelector('img') || document.createElement('img');
            if (!img.src) {
                img.className = 'w-full h-full object-cover';
                container.querySelector('.rounded-full').innerHTML = '';
                container.querySelector('.rounded-full').appendChild(img);
            }
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    document.querySelectorAll('input, textarea').forEach(el => {
        el.addEventListener('focus', () => {
            const label = el.closest('.flex.flex-col')?.querySelector('label');
            if (label) label.style.color = '#775a19';
        });
        el.addEventListener('blur', () => {
            const label = el.closest('.flex.flex-col')?.querySelector('label');
            if (label) label.style.color = '';
        });
    });
</script>
@endsection
