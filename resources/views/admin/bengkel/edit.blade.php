@extends('layouts.admin')

@section('title', 'Edit Bengkel')
@section('page_title', 'Edit Bengkel')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-surface-container border border-outline-variant/10 rounded p-stack-md">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary mb-stack-md">{{ $bengkel->name }}</h2>
        <form method="POST" action="{{ route('admin.bengkel.update', $bengkel) }}" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block font-label-caps text-label-caps text-primary mb-1">Nama Bengkel</label>
                <input type="text" name="name" id="name" value="{{ old('name', $bengkel->name) }}" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                @error('name') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="owner_name" class="block font-label-caps text-label-caps text-primary mb-1">Nama Owner</label>
                <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $bengkel->owner_name) }}"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
            </div>
            <div>
                <label for="phone" class="block font-label-caps text-label-caps text-primary mb-1">Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $bengkel->phone) }}" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                @error('phone') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="address" class="block font-label-caps text-label-caps text-primary mb-1">Alamat</label>
                <textarea name="address" id="address" rows="3" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary resize-none">{{ old('address', $bengkel->address) }}</textarea>
                @error('address') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="latitude" class="block font-label-caps text-label-caps text-primary mb-1">Latitude</label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $bengkel->latitude) }}"
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                </div>
                <div>
                    <label for="longitude" class="block font-label-caps text-label-caps text-primary mb-1">Longitude</label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $bengkel->longitude) }}"
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                </div>
            </div>
            <div>
                <label for="status" class="block font-label-caps text-label-caps text-primary mb-1">Status</label>
                <select name="status" id="status" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                    <option value="active" {{ $bengkel->status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $bengkel->status === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div>
                <label for="image" class="block font-label-caps text-label-caps text-primary mb-1">Gambar</label>
                @if ($bengkel->image)
                    <div class="mb-2">
                        <img src="{{ $bengkel->image_url }}" alt="{{ $bengkel->name }}" class="w-32 h-32 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
            </div>
            <div class="flex justify-end gap-4 pt-4 border-t border-outline-variant/10">
                <a href="{{ route('admin.bengkel.index') }}"
                    class="px-4 py-2 font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-primary text-on-primary rounded hover:bg-primary-container hover:text-on-primary transition-colors font-label-caps text-label-caps">Perbarui Bengkel</button>
            </div>
        </form>
    </div>
</div>
@endsection
