@extends('layouts.admin')

@section('title', 'Inventaris')
@section('page_title', 'Inventaris')

@section('content')
<div class="flex justify-between items-center mb-stack-md">
    <div>
        <p class="font-body-md text-body-md text-on-surface-variant">Kelola inventaris produk Anda</p>
    </div>
    <button onclick="document.getElementById('createProductModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded hover:bg-primary-container hover:text-on-primary transition-colors font-label-caps text-label-caps">
        <span class="material-symbols-outlined">add</span> Tambah Produk Baru
    </button>
</div>

<div class="bg-surface-container border border-outline-variant/10 rounded overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-outline-variant/10 bg-surface-container-high">
                    <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Nama Produk</th>
                    <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="text-right p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Harga</th>
                    <th class="text-center p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Stok</th>
                    <th class="text-center p-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                @if ($product->image)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded object-cover bg-surface-container-high">
                                @else
                                    <div class="w-10 h-10 rounded bg-surface-container-high flex items-center justify-center">
                                        <span class="material-symbols-outlined text-on-surface-variant">inventory_2</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-body-md text-body-md text-primary font-semibold">{{ $product->name }}</p>
                                    <p class="font-technical-mono text-technical-mono text-on-surface-variant">ID: #{{ $product->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 bg-surface-container-high rounded text-sm text-on-surface-variant">
                                {{ $product->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="p-4 text-right font-technical-mono text-technical-mono text-primary">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="p-4 text-center">
                            <span class="font-body-md text-body-md {{ $product->stock > 0 ? 'text-secondary' : 'text-error' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                    class="flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors font-label-caps text-label-caps">
                                    <span class="material-symbols-outlined text-sm">edit</span> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus {{ $product->name }}?')"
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
                            <span class="material-symbols-outlined text-4xl block mb-2">inventory_2</span>
                            <p>Belum ada produk. Klik "Tambah Produk Baru" untuk memulai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($products->hasPages())
    <div class="mt-stack-md">
        {{ $products->links() }}
    </div>
@endif

{{-- Create Product Modal --}}
<div id="createProductModal" class="hidden fixed inset-0 z-50 modal-overlay flex items-center justify-center bg-black/30"
    onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-surface rounded shadow-xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center p-stack-md border-b border-outline-variant/10">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Produk Baru</h2>
            <button onclick="document.getElementById('createProductModal').classList.add('hidden')" class="text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.products.store') }}" class="p-stack-md space-y-4" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name" class="block font-label-caps text-label-caps text-primary mb-1">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                @error('name') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="block font-label-caps text-label-caps text-primary mb-1">Kategori</label>
                <select name="category_id" id="category_id" required
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="description" class="block font-label-caps text-label-caps text-primary mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary resize-none">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block font-label-caps text-label-caps text-primary mb-1">Harga</label>
                    <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" required
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                    @error('price') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stock" class="block font-label-caps text-label-caps text-primary mb-1">Stok</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" required
                        class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
                    @error('stock') <p class="text-error text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="image" class="block font-label-caps text-label-caps text-primary mb-1">Gambar</label>
                <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                    class="form-underlined w-full py-2 font-body-md text-body-md text-primary">
            </div>
            <div class="flex justify-end gap-4 pt-4 border-t border-outline-variant/10">
                <button type="button" onclick="document.getElementById('createProductModal').classList.add('hidden')"
                    class="px-4 py-2 font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">Batal</button>
                <button type="submit"
                    class="px-6 py-2 bg-primary text-on-primary rounded hover:bg-primary-container hover:text-on-primary transition-colors font-label-caps text-label-caps">Buat Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection
