@extends('layouts.admin')

@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
<div class="mb-stack-lg">
    <p class="font-label-caps text-label-caps text-on-surface-variant">Kelola kategori produk</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
    <div class="bg-white border border-outline-variant/20 shadow-sm p-stack-md">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary mb-stack-md">Buat Kategori</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Nama Kategori</label>
                <input type="text" name="name" placeholder="cth. Sistem Rem" required
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-lg">
            </div>
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block">Deskripsi</label>
                <textarea name="description" placeholder="Deskripsi opsional" rows="2"
                    class="w-full bg-surface-container-low border-b-2 border-primary/20 border-t-0 border-x-0 focus:border-secondary focus:ring-0 px-0 pb-2 text-primary font-body-md resize-none"></textarea>
            </div>
            <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container transition-all">Buat</button>
        </form>
    </div>

    <div class="bg-white border border-outline-variant/20 shadow-sm overflow-hidden">
        <div class="p-stack-md border-b border-outline-variant/10">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Semua Kategori</h2>
        </div>
        @if ($categories->isEmpty())
            <div class="p-8 text-center text-on-surface-variant">Belum ada kategori.</div>
        @else
            <table class="w-full text-left">
                <thead class="bg-surface-container">
                    <tr>
                        <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Nama</th>
                        <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Produk</th>
                        <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/5">
                    @foreach ($categories as $cat)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-4 font-body-md text-primary">{{ $cat->name }}</td>
                            <td class="p-4 text-center font-technical-mono">{{ $cat->products_count }}</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus kategori {{ $cat->name }}?')"
                                        class="text-on-surface-variant hover:text-error transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
