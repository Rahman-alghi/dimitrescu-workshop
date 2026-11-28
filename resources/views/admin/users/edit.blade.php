@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-outline-variant/20 shadow-sm p-stack-md">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary mb-stack-md border-b border-outline-variant/10 pb-stack-md">Edit Pengguna: {{ $user->name }}</h2>
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Password Baru (kosongkan jika tidak ingin mengganti)</label>
                <input type="password" name="password"
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Peran Akses</label>
                <select name="role" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-md appearance-none">
                    <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner Sistem</option>
                </select>
                <p class="text-[10px] text-on-surface-variant italic">*Mengubah peran dapat memicu verifikasi ulang untuk akun owner.</p>
            </div>

            <div class="flex justify-end gap-gutter pt-stack-md border-t border-outline-variant/10">
                <a href="{{ route('admin.users') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-3 px-6">Batal</a>
                <button type="submit" class="bg-primary text-on-primary px-12 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container shadow-md">Perbarui Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection
