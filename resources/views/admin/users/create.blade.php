@extends('layouts.admin')

@section('title', 'Buat Pengguna')
@section('page_title', 'Buat Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-outline-variant/20 shadow-sm p-stack-md">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary mb-stack-md border-b border-outline-variant/10 pb-stack-md">Buat Pengguna Internal</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
                @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
                @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
                @error('password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Peran Akses</label>
                <select name="role" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-md appearance-none">
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner Sistem</option>
                </select>
                <p class="text-[10px] text-on-surface-variant italic mt-1">*Peran terbatas untuk level eksekutif internal.</p>
            </div>

            <div class="flex justify-end gap-gutter pt-stack-md border-t border-outline-variant/10">
                <a href="{{ route('admin.users') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-3 px-6">Batal</a>
                <button type="submit" class="bg-primary text-on-primary px-12 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container shadow-md">Buat Token Akses</button>
            </div>
        </form>
    </div>
</div>
@endsection
