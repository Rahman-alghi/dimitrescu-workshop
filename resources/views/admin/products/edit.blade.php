@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Inventaris')

@section('content')
<nav class="flex items-center gap-2 mb-stack-sm">
    <span class="font-label-caps text-[10px] text-on-surface-variant">ADMIN</span>
    <span class="material-symbols-outlined text-[12px] text-outline-variant">chevron_right</span>
    <a href="{{ route('admin.products') }}" class="font-label-caps text-[10px] text-on-surface-variant hover:text-secondary transition-colors">INVENTORY</a>
    <span class="material-symbols-outlined text-[12px] text-outline-variant">chevron_right</span>
    <span class="font-label-caps text-[10px] text-secondary font-bold">EDIT PRODUK</span>
</nav>

<header class="mb-stack-lg border-b border-outline-variant/20 pb-stack-md flex justify-between items-end">
    <div>
        <h2 class="font-headline-md text-headline-md text-primary">Edit Detail Produk</h2>
        <p class="font-body-md text-on-surface-variant opacity-70 mt-1">Ubah informasi produk untuk #{{ $product->id }}</p>
    </div>
    <div class="font-technical-mono text-[12px] text-secondary uppercase bg-secondary-container/20 px-3 py-1 border border-secondary/20">
        STATUS: {{ $product->stock > 0 ? 'TERSEDIA' : 'HABIS' }}
    </div>
</header>

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-8 space-y-stack-lg">
            <div class="space-y-stack-md">
                <div class="grid grid-cols-2 gap-gutter">
                    <div class="border-b border-on-surface-variant/30">
                        <label for="name" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">NAMA PRODUK</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                            class="w-full bg-transparent border-none p-0 pb-2 font-headline-sm text-headline-sm text-primary focus:ring-0 @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="border-b border-on-surface-variant/30">
                        <label class="block font-label-caps text-label-caps text-on-surface-variant mb-2">ID PRODUK</label>
                        <input type="text" disabled value="#{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}"
                            class="w-full bg-transparent border-none p-0 pb-2 font-technical-mono text-body-md text-on-surface-variant opacity-60 focus:ring-0">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-gutter pt-stack-sm">
                    <div class="border-b border-on-surface-variant/30">
                        <label for="category_id" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">KATEGORI</label>
                        <select name="category_id" id="category_id" required
                            class="w-full bg-transparent border-none p-0 pb-2 font-body-md text-primary appearance-none cursor-pointer focus:ring-0">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="border-b border-on-surface-variant/30">
                        <label for="stock" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">STOK SAAT INI</label>
                        <div class="flex items-center justify-between pb-2">
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required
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
                            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" required
                                class="w-full bg-transparent border-none p-0 font-headline-sm text-headline-sm text-secondary font-bold focus:ring-0 @error('price') border-red-500 @enderror">
                        </div>
                        @error('price') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-stack-sm">
                    <label for="description" class="block font-label-caps text-label-caps text-on-surface-variant mb-2">DESKRIPSI DETAIL</label>
                    <div class="p-stack-sm bg-surface-container/30 border border-outline-variant/10">
                        <textarea name="description" id="description" rows="6"
                            class="w-full bg-transparent border-none p-0 font-body-md text-on-surface leading-relaxed resize-none focus:ring-0">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-4 space-y-stack-md">
            <div class="bg-white border border-outline-variant/10 p-4 relative group">
                <label class="block font-label-caps text-label-caps text-on-surface-variant mb-4">GAMBAR PRODUK</label>
                <div class="aspect-square bg-surface-container relative overflow-hidden flex items-center justify-center">
                    @if ($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-outline">
                            <span class="material-symbols-outlined text-6xl">image</span>
                        </div>
                    @endif
                    <label for="image" class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                        <div class="text-center text-white">
                            <span class="material-symbols-outlined text-4xl">cloud_upload</span>
                            <p class="font-label-caps text-[10px] mt-2">GANTI GAMBAR</p>
                        </div>
                    </label>
                </div>
                <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                <div class="mt-4 flex justify-between items-center">
                    <p class="font-technical-mono text-[10px] text-on-surface-variant">
                        @if ($product->image)
                            FILE: {{ basename($product->image) }}
                        @else
                            TIDAK ADA GAMBAR
                        @endif
                    </p>
                    @if ($product->image)
                        <label class="text-secondary font-label-caps text-[10px] underline cursor-pointer hover:text-error transition-colors">
                            <input type="checkbox" name="remove_image" value="1" class="hidden" onchange="this.parentElement.classList.toggle('text-error')">
                            HAPUS
                        </label>
                    @endif
                </div>
            </div>

            <div class="bg-surface-container-low border border-outline-variant/10 p-6">
                <h4 class="font-label-caps text-label-caps text-primary mb-4 border-b border-outline-variant/10 pb-2">INFO PRODUK</h4>
                <ul class="space-y-3">
                    <li class="flex justify-between items-center border-b border-outline-variant/5 pb-1">
                        <span class="font-label-caps text-[10px] text-on-surface-variant">SLUG</span>
                        <span class="font-technical-mono text-[11px] text-primary">{{ $product->slug }}</span>
                    </li>
                    <li class="flex justify-between items-center border-b border-outline-variant/5 pb-1">
                        <span class="font-label-caps text-[10px] text-on-surface-variant">DIBUAT</span>
                        <span class="font-technical-mono text-[11px] text-primary">{{ $product->created_at->format('M d, Y') }}</span>
                    </li>
                    <li class="flex justify-between items-center border-b border-outline-variant/5 pb-1">
                        <span class="font-label-caps text-[10px] text-on-surface-variant">DIPERBARUI</span>
                        <span class="font-technical-mono text-[11px] text-primary">{{ $product->updated_at->format('M d, Y') }}</span>
                    </li>
                    <li class="flex justify-between items-center">
                        <span class="font-label-caps text-[10px] text-on-surface-variant">KATEGORI</span>
                        <span class="font-technical-mono text-[11px] text-primary">{{ $product->category->name ?? '-' }}</span>
                    </li>
                </ul>
                <div class="mt-6 p-3 bg-white border border-secondary/30 flex items-start gap-3">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">verified</span>
                    <div>
                        <p class="font-label-caps text-[10px] text-secondary font-bold">TERVERIFIKASI</p>
                        <p class="font-technical-mono text-[9px] text-on-surface-variant leading-tight">SISTEM INVENTARIS PRODUK</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-stack-lg border-t border-outline-variant/20 pt-stack-md flex justify-between items-center">
        <p class="font-technical-mono text-[11px] text-on-surface-variant italic">
            * Perubahan akan dicatat untuk audit
        </p>
        <div class="flex gap-stack-md">
            <a href="{{ route('admin.products') }}"
                class="px-8 py-3 font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors border-b-2 border-transparent hover:border-outline-variant">
                CANCEL
            </a>
            <button type="submit"
                class="bg-primary text-on-primary px-10 py-3 font-label-caps text-label-caps font-bold transition-transform active:scale-95 shadow-lg">
                SIMPAN PERUBAHAN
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
                const img = document.querySelector('.aspect-square img');
                const placeholder = document.querySelector('.aspect-square .text-outline');
                if (img) {
                    img.src = ev.target.result;
                } else {
                    const container = document.querySelector('.aspect-square');
                    if (placeholder) placeholder.remove();
                    const newImg = document.createElement('img');
                    newImg.src = ev.target.result;
                    newImg.className = 'w-full h-full object-cover';
                    container.insertBefore(newImg, container.firstChild);
                }
                document.querySelector('.mt-4 .font-technical-mono').textContent = 'FILE: ' + this.files[0].name;
            }.bind(this);
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endpush
@endsection