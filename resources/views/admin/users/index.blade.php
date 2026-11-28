@extends('layouts.admin')

@section('title', 'Pengguna')
@section('page_title', 'Admin Console')

@section('content')
<div class="flex justify-between items-end mb-stack-lg border-b border-primary/10 pb-stack-md">
    <div>
        <p class="font-label-caps text-label-caps text-secondary mb-2">ADMINISTRASI SISTEM</p>
        <h2 class="font-display-lg text-display-lg text-primary">Kontrol Akses Internal</h2>
    </div>
    <button onclick="toggleModal('userModal')"
        class="bg-primary text-on-primary px-8 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container transition-all active:scale-95 shadow-sm inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-sm">person_add</span>
        Tambah Pengguna Internal
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-stack-lg">
    <div class="p-stack-md bg-white border border-outline-variant/10 rounded-lg">
        <p class="font-label-caps text-label-caps text-on-surface-variant">Admin Aktif</p>
        <p class="font-headline-md text-headline-md text-primary mt-1">{{ $activeAdmins }}</p>
    </div>
    <div class="p-stack-md bg-white border border-outline-variant/10 rounded-lg">
        <p class="font-label-caps text-label-caps text-on-surface-variant">Owner Sistem</p>
        <p class="font-headline-md text-headline-md text-primary mt-1">{{ $systemOwners }}</p>
    </div>
    <div class="p-stack-md bg-white border border-outline-variant/10 rounded-lg">
        <p class="font-label-caps text-label-caps text-on-surface-variant">Undangan Tertunda</p>
        <p class="font-headline-md text-headline-md text-secondary mt-1">{{ $pendingInvitations }}</p>
    </div>
</div>

<div class="bg-white border border-outline-variant/20 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-surface-container">
                <th class="p-stack-md font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/20">Nama &amp; Identitas</th>
                <th class="p-stack-md font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/20">Alamat Email</th>
                <th class="p-stack-md font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/20">Peran</th>
                <th class="p-stack-md font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/20">Status</th>
                <th class="p-stack-md font-label-caps text-label-caps text-on-surface-variant border-b border-outline-variant/20 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="font-body-md">
            @forelse ($users as $user)
                <tr class="hover:bg-surface-container-low transition-colors duration-150">
                    <td class="p-stack-md">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-outline-variant/30 flex items-center justify-center font-technical-mono text-xs uppercase">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div>
                                <span class="font-bold block">{{ $user->name }}</span>
                                <span class="font-technical-mono text-[10px] text-on-surface-variant">ID: HH-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}-{{ strtoupper(substr($user->role, 0, 3)) }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="p-stack-md text-on-surface-variant">{{ $user->email }}</td>
                    <td class="p-stack-md">
                        <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-widest inline-block
                            {{ $user->role === 'owner' ? 'bg-primary/10 text-primary' : '' }}
                            {{ $user->role === 'admin' ? 'bg-secondary/10 text-secondary' : '' }}
                            {{ $user->role === 'customer' ? 'bg-surface-container-high text-on-surface-variant' : '' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="p-stack-md">
                        @if ($user->role === 'owner')
                            <span class="text-xs {{ $user->is_verified ? 'text-green-600' : 'text-secondary' }}">
                                {{ $user->is_verified ? 'Terverifikasi' : 'Menunggu' }}
                            </span>
                        @else
                            <span class="text-xs text-on-surface-variant">Aktif</span>
                        @endif
                    </td>
                    <td class="p-stack-md text-right">
                        <div class="flex justify-end gap-3 items-center">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-on-surface-variant hover:text-primary transition-colors">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </a>
                            @if ($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pengguna {{ $user->name }}?')"
                                        class="text-on-surface-variant hover:text-error transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-on-surface-variant">Tidak ada pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if ($users->hasPages())
        <div class="p-stack-md bg-surface flex justify-between items-center border-t border-outline-variant/10">
            <span class="font-technical-mono text-xs text-on-surface-variant uppercase">Jumlah Catatan: {{ $users->total() }} Total Pengguna</span>
            <div>{{ $users->links() }}</div>
        </div>
    @endif
</div>

{{-- Create User Modal --}}
<div class="fixed inset-0 z-[60] hidden items-center justify-center p-gutter" id="userModal">
    <div class="modal-overlay absolute inset-0" onclick="toggleModal('userModal')"></div>
    <div class="relative bg-white w-full max-w-xl shadow-xl overflow-hidden" onclick="event.stopPropagation()">
        <div class="p-stack-md bg-primary-container text-on-primary flex justify-between items-center">
            <div>
                <h3 class="font-headline-sm text-headline-sm">Buat Pengguna Internal</h3>
                <p class="font-technical-mono text-[10px] text-on-primary-container uppercase tracking-widest mt-1">Level Autentikasi: Akses Prioritas Tinggi</p>
            </div>
            <button class="hover:rotate-90 transition-transform" onclick="toggleModal('userModal')" type="button">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" class="p-stack-lg space-y-6">
            @csrf
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg placeholder:text-outline-variant"
                    placeholder="cth. Julian Montgomery">
                @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Alamat Email Perusahaan</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg placeholder:text-outline-variant"
                    placeholder="user@dimitrescu.com">
                @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Password Awal</label>
                <input type="password" name="password" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg placeholder:text-outline-variant"
                    placeholder="Min. 8 karakter">
                @error('password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-gutter">
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant block">Peran Akses</label>
                    <select name="role" required
                        class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-md appearance-none">
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner Sistem</option>
                    </select>
                    <p class="text-[10px] text-on-surface-variant italic mt-1">*Peran terbatas untuk level eksekutif internal saja.</p>
                </div>
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant block">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg placeholder:text-outline-variant"
                        placeholder="Masukkan ulang password">
                </div>
            </div>
            <div class="flex gap-4 p-4 bg-secondary/5 border-l-4 border-secondary rounded-r">
                <span class="material-symbols-outlined text-secondary">verified_user</span>
                    <p class="text-xs text-on-secondary-container leading-relaxed">
                        Dengan membuat pengguna ini, Anda memberikan akses ke data inventaris eksklusif, kontrak mitra, dan konfigurasi sistem master. Tindakan ini dicatat untuk kepatuhan audit.
                </p>
            </div>
            <div class="flex justify-end gap-gutter pt-stack-md border-t border-outline-variant/10">
                <button class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary py-3 px-6" onclick="toggleModal('userModal')" type="button">Batal</button>
                <button type="submit" class="bg-primary text-on-primary px-12 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container shadow-md">Buat Token Akses</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    }
</script>
@endpush
