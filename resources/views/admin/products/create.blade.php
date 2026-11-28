@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Inventaris')

@section('content')
<nav class="flex items-center gap-2 mb-stack-sm">
    <span class="font-label-caps text-[10px] text-on-surface-variant">ADMIN</span>
    <span class="material-symbols-outlined text-[12px] text-outline-variant">chevron_right</span>
    <a href="{{ route('admin.products') }}" class="font-label-caps text-[10px] text-on-surface-variant hover:text-secondary transition-colors">INVENTORY</a>
    <span class="material-symbols-outlined text-[12px] text-outline-variant">chevron_right</span>
    <span class="font-label-caps text-[10px] text-secondary font-bold">PRODUK BARU</span>
</nav>

<header class="mb-stack-lg border-b border-outline-variant/20 pb-stack-md flex justify-between items-end">
    <div>
        <h2 class="font-headline-md text-headline-md text-primary">Buat Produk Baru</h2>
        <p class="font-body-md text-on-surface-variant opacity-70 mt-1">Tambah produk baru ke katalog inventaris Anda</p>
    </div>
</header>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-8 space-y-stack-lg">
            <div class="space-y-stack-md">
                <div class="grid grid-cols-2 gap-gutter">
                    <div class="border-b border-on-surface-variant/30">
                        <label for="name" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">NAMA PRODUK</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full bg-transparent border-none p-0 pb-2 font-headline-sm text-headline-sm text-primary focus:ring-0 @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="border-b border-on-surface-variant/30">
                        <label class="block font-label-caps text-label-caps text-on-surface-variant mb-2">STATUS</label>
                        <input type="text" disabled value="PRODUK BARU"
                            class="w-full bg-transparent border-none p-0 pb-2 font-technical-mono text-body-md text-secondary font-bold focus:ring-0">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-gutter pt-stack-sm">
                    <div class="border-b border-on-surface-variant/30">
                        <label for="category_id" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">KATEGORI</label>
                        <select name="category_id" id="category_id" required
                            class="w-full bg-transparent border-none p-0 pb-2 font-body-md text-primary appearance-none cursor-pointer focus:ring-0">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="border-b border-on-surface-variant/30">
                        <label for="stock" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">STOK AWAL</label>
                        <div class="flex items-center justify-between pb-2">
                            <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" required
                                class="w-full bg-transparent border-none p-0 font-body-md text-primary focus:ring-0 @error('stock') border-red-500 @enderror">
                            <span class="font-technical-mono text-[10px] text-secondary">UNIT</span>
                        </div>
                        @error('stock') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-stack-sm">
                    <div class="border-b border-on-surface-variant/30 max-w-xs">
                        <label for="price" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">HARGA (Rp)</label>
                        <div class="flex items-center pb-2">
                            <span class="text-secondary font-bold mr-2">Rp</span>
                            <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" required
                                class="w-full bg-transparent border-none p-0 font-headline-sm text-headline-sm text-secondary font-bold focus:ring-0 @error('price') border-red-500 @enderror">
                        </div>
                        @error('price') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-stack-sm">
                    <label for="description" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">DESKRIPSI DETAIL</label>
                    <div class="p-stack-sm bg-surface-container/30 border border-outline-variant/10">
                        <textarea name="description" id="description" rows="6"
                            class="w-full bg-transparent border-none p-0 font-body-md text-on-surface leading-relaxed resize-none focus:ring-0">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-4 space-y-stack-md">
            <div class="bg-white border border-outline-variant/10 p-4 relative group">
                <label class="block font-label-caps text-label-caps text-on-surface-variant mb-4">GAMBAR PRODUK</label>
                <label for="image" class="aspect-square bg-surface-container relative overflow-hidden flex items-center justify-center cursor-pointer group-hover:bg-surface-container-higher transition-colors">
                    <div class="text-center text-outline" id="image-placeholder">
                        <span class="material-symbols-outlined text-6xl">cloud_upload</span>
                        <p class="font-label-caps text-[10px] mt-2">KLIK UNGGAH</p>
                    </div>
                    <img id="image-preview" class="w-full h-full object-cover hidden absolute inset-0">
                </label>
                <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                <div class="mt-4">
                    <p class="font-technical-mono text-[10px] text-on-surface-variant" id="file-name">TIDAK ADA FILE</p>
                </div>
            </div>

            <div class="bg-surface-container-low border border-outline-variant/10 p-6">
                <h4 class="font-label-caps text-label-caps text-primary mb-4 border-b border-outline-variant/10 pb-2">PANDUAN</h4>
                <ul class="space-y-3 text-sm text-on-surface-variant">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                        <span>Format: JPG, PNG, WebP</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                        <span>Maks. ukuran: 2MB</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
                        <span>Rasio kotak direkomendasikan</span>
                    </li>
                </ul>
                <div class="mt-6 p-3 bg-white border border-secondary/30 flex items-start gap-3">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">info</span>
                    <div>
                        <p class="font-label-caps text-[10px] text-secondary font-bold">CATATAN</p>
                        <p class="font-technical-mono text-[9px] text-on-surface-variant leading-tight">Bidang dengan * wajib diisi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-stack-lg border-t border-outline-variant/20 pt-stack-md flex justify-between items-center">
        <p class="font-technical-mono text-[11px] text-on-surface-variant italic">
            * Produk baru akan langsung terlihat di toko
        </p>
        <div class="flex gap-stack-md">
            <a href="{{ route('admin.products') }}"
                class="px-8 py-3 font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors border-b-2 border-transparent hover:border-outline-variant">
                CANCEL
            </a>
            <button type="submit"
                class="bg-primary text-on-primary px-10 py-3 font-label-caps text-label-caps font-bold transition-transform active:scale-95 shadow-lg">
                BUAT PRODUK
            </button>
        </div>
    </footer>
</form>

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                const preview = document.getElementById('image-preview');
                const placeholder = document.getElementById('image-placeholder');
                preview.src = ev.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                document.getElementById('file-name').textContent = 'FILE: ' + this.files[0].name;
            }.bind(this);
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endpush
@endsection