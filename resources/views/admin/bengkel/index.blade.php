@extends('layouts.admin')

@section('title', 'Bengkel Mitra')
@section('page_title', 'Bengkel Mitra')

@section('content')
<div class="flex justify-between items-center mb-stack-md">
    <div>
        <p class="font-body-md text-body-md text-on-surface-variant">Kelola lokasi bengkel mitra Anda</p>
    </div>
    <button onclick="document.getElementById('createGarageModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded hover:bg-primary-container hover:text-on-primary transition-colors font-label-caps text-label-caps">
        <span class="material-symbols-outlined">add</span> Tambah Bengkel
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
    <div class="bg-surface-container border border-outline-variant/10 p-stack-md rounded">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Total Bengkel</p>
        <p class="font-display-lg-mobile text-display-lg-mobile font-bold text-primary mt-2">{{ $garages->total() }}</p>
    </div>
    <div class="bg-surface-container border border-outline-variant/10 p-stack-md rounded">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Aktif</p>
        <p class="font-display-lg-mobile text-display-lg-mobile font-bold text-secondary mt-2">{{ $totalActive }}</p>
    </div>
    <div class="bg-surface-container border border-outline-variant/10 p-stack-md rounded">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tidak Aktif</p>
        <p class="font-display-lg-mobile text-display-lg-mobile font-bold text-on-surface-variant mt-2">{{ $totalInactive }}</p>
    </div>
    <div class="bg-surface-container border border-outline-variant/10 p-stack-md rounded">
        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Halaman Ini</p>
        <p class="font-display-lg-mobile text-display-lg-mobile font-bold text-primary mt-2">{{ $garages->count() }}</p>
    </div>
</div>

<div class="bg-surface-container border border-outline-variant/10 rounded overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-outline-variant/10 bg-surface-container-high">
                    <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Bengkel</th>
                    <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Owner</th>
                    <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kontak</th>
                    <th class="text-center p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Status</th>
                    <th class="text-center p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($garages as $garage)
                    <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                @if ($garage->image)
                                    <img src="{{ $garage->image_url }}" alt="{{ $garage->name }}" class="w-10 h-10 rounded object-cover bg-surface-container-high">
                                @else
                                    <div class="w-10 h-10 rounded bg-surface-container-high flex items-center justify-center">
                                        <span class="material-symbols-outlined text-on-surface-variant">precision_manufacturing</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-body-md text-body-md text-primary font-semibold">{{ $garage->name }}</p>
                                    <p class="font-technical-mono text-technical-mono text-on-surface-variant">{{ Str::limit($garage->address, 40) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-on-surface-variant">{{ $garage->owner_name ?? '-' }}</td>
                        <td class="p-4 font-technical-mono text-technical-mono text-on-surface-variant">{{ $garage->phone }}</td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded text-xs font-label-caps text-label-caps uppercase
                                {{ $garage->status === 'active' ? 'bg-secondary/20 text-secondary' : 'bg-surface-container-high text-on-surface-variant' }}">
                                {{ $garage->status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.bengkel.edit', $garage) }}"
                                    class="flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors font-label-caps text-label-caps">
                                    <span class="material-symbols-outlined text-sm">edit</span> Edit
                                </a>
                                <form action="{{ route('admin.bengkel.destroy', $garage) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus {{ $garage->name }}?')"
                                        class="flex items-center gap-1 text-on-surface-variant hover:text-error transition-colors font-label-caps text-label-caps">
                                        <span class="material-symbols-outlined text-sm">delete</span> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-4xl block mb-2">precision_manufacturing</span>
                            <p>Belum ada bengkel mitra. Klik "Tambah Bengkel" untuk mendaftarkan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($garages->hasPages())
    <div class="mt-stack-md">
        {{ $garages->links() }}
    </div>
@endif

{{-- Create Garage Modal --}}
<div id="createGarageModal" class="hidden fixed inset-0 z-50 modal-overlay flex items-center justify-center bg-black/30"
    onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-surface rounded shadow-xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center p-stack-md border-b border-outline-variant/10">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Bengkel Baru</h2>
            <button onclick="document.getElementById('createGarageModal').classList.add('hidden')" class="text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.bengkel.store') }}" class="p-stack-md space-y-4" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name" class="block font-label-caps text-label-caps text-primary mb-1">Nama Bengkel</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                @error('name') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="owner_name" class="block font-label-caps text-label-caps text-primary mb-1">Nama Owner</label>
                <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name') }}"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
            </div>
            <div>
                <label for="phone" class="block font-label-caps text-label-caps text-primary mb-1">Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                @error('phone') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="address" class="block font-label-caps text-label-caps text-primary mb-1">Alamat</label>
                <textarea name="address" id="address" rows="3" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary resize-none">{{ old('address') }}</textarea>
                @error('address') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="latitude" class="block font-label-caps text-label-caps text-primary mb-1">Latitude</label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}"
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                </div>
                <div>
                    <label for="longitude" class="block font-label-caps text-label-caps text-primary mb-1">Longitude</label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}"
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                </div>
            </div>
            <div>
                <label for="status" class="block font-label-caps text-label-caps text-primary mb-1">Status</label>
                <select name="status" id="status" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div>
                <label for="image" class="block font-label-caps text-label-caps text-primary mb-1">Gambar</label>
                <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
            </div>
            <div class="flex justify-end gap-4 pt-4 border-t border-outline-variant/10">
                <button type="button" onclick="document.getElementById('createGarageModal').classList.add('hidden')"
                    class="px-4 py-2 font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">Batal</button>
                <button type="submit"
                    class="px-6 py-2 bg-primary text-on-primary rounded hover:bg-primary-container hover:text-on-primary transition-colors font-label-caps text-label-caps">Buat Bengkel</button>
            </div>
        </form>
    </div>
</div>
@endsection
