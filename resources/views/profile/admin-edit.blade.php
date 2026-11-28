@extends(Auth::user()->isOwner() ? 'layouts.owner' : 'layouts.admin')

@section('title', 'Profil')
@section('page_title')
    {{ Auth::user()->isOwner() ? 'Profil Owner' : 'Konsol Admin' }}
@endsection

@section('content')
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
<div class="flex flex-col lg:flex-row gap-gutter">
    <div class="lg:w-80 shrink-0 space-y-gutter">
        <div class="bg-white border border-outline-variant/20 p-stack-md text-center">
            <div class="relative group w-28 h-28 mx-auto">
                <div class="w-full h-full rounded-full bg-primary-container flex items-center justify-center overflow-hidden">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar_url }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-on-primary-container font-bold text-4xl">{{ substr($user->name, 0, 1) }}</span>
                    @endif
                </div>
                <label for="avatar" class="absolute inset-0 rounded-full bg-black/0 group-hover:bg-black/40 transition-colors cursor-pointer flex items-center justify-center">
                    <span class="material-symbols-outlined text-white opacity-0 group-hover:opacity-100 transition-opacity">camera_alt</span>
                </label>
                <input type="file" name="avatar" id="avatar" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewAvatar(event)">
            </div>
            @if ($user->avatar)
                <label class="flex items-center justify-center gap-2 text-xs text-error cursor-pointer hover:underline mt-2">
                    <input type="checkbox" name="remove_avatar" value="1" class="rounded border-error/50 text-error focus:ring-error/30">
                    Hapus foto
                </label>
            @endif
            @error('avatar') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            <h2 class="font-headline-sm text-headline-sm text-primary mt-stack-md">{{ $user->name }}</h2>
            <span class="inline-block px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest mt-2
                {{ $user->role === 'owner' ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary' }}">
                {{ $user->role }}
            </span>
            <div class="mt-stack-md pt-stack-md border-t border-outline-variant/10 grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="font-label-caps text-label-caps text-on-surface-variant">Pesanan</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $totalOrders }}</p>
                </div>
                <div>
                    <p class="font-label-caps text-label-caps text-on-surface-variant">Bergabung</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $user->created_at->format('M Y') }}</p>
                </div>
            </div>
        </div>
        <div class="bg-primary-container p-stack-md text-on-primary-container">
            <p class="font-technical-mono text-technical-mono uppercase tracking-tighter">Dimitrescu Sparepart</p>
            <p class="font-technical-mono text-technical-mono text-xs mt-4 opacity-60">{{ strtoupper($user->role) }} ACCESS</p>
            <p class="font-headline-sm text-headline-sm text-primary-fixed-dim mt-1">{{ strtoupper($user->name) }}</p>
        </div>
    </div>

    <div class="flex-1 space-y-gutter">

            <div class="bg-white border border-outline-variant/20 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/10 pb-4">Informasi Akun</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="name">Nama Lengkap</label>
                        <input name="name" id="name" type="text" value="{{ old('name', $user->name) }}"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg @error('name') border-error @enderror">
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="email">Email</label>
                        <input name="email" id="email" type="email" value="{{ old('email', $user->email) }}"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg @error('email') border-error @enderror">
                        @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="phone">Telepon</label>
                        <input name="phone" id="phone" type="tel" value="{{ old('phone', $user->phone) }}"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-outline-variant/20 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/10 pb-4">Alamat</h3>
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant block" for="address">Alamat</label>
                    <textarea name="address" id="address" rows="3"
                        class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg resize-none">{{ old('address', $user->address) }}</textarea>
                </div>
            </div>

            <div class="bg-white border border-outline-variant/20 p-stack-md space-y-gutter">
                <h3 class="font-headline-sm text-headline-sm text-primary border-b border-outline-variant/10 pb-4">Ganti Password</h3>
                <p class="text-sm text-on-surface-variant mb-4">Kosongkan jika tidak ingin mengganti password.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="current_password">Password Saat Ini</label>
                        <input name="current_password" id="current_password" type="password"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg @error('current_password') border-error @enderror">
                        @error('current_password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="new_password">Password Baru</label>
                        <input name="new_password" id="new_password" type="password"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg @error('new_password') border-error @enderror">
                        @error('new_password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="new_password_confirmation">Konfirmasi Password Baru</label>
                        <input name="new_password_confirmation" id="new_password_confirmation" type="password"
                            class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-gutter">
                <a href="{{ url()->previous() }}"
                    class="px-gutter py-3 border-2 border-secondary text-secondary font-label-caps text-label-caps hover:bg-secondary/5 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-gutter py-3 bg-primary text-on-primary font-label-caps text-label-caps hover:bg-primary-container transition-all active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const container = event.target.closest('.relative.group');
            const wrapper = container.querySelector('.rounded-full');
            const img = wrapper.querySelector('img') || document.createElement('img');
            if (!img.src) {
                img.className = 'w-full h-full object-cover';
                wrapper.innerHTML = '';
                wrapper.appendChild(img);
            }
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
@endsection
