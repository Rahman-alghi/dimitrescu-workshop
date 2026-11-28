@extends('layouts.admin')

@section('title', 'Verifikasi')
@section('page_title', 'Verifikasi')

@section('content')
<div class="mb-stack-lg">
    <p class="font-label-caps text-label-caps text-on-surface-variant">Tinjau dan setujui aplikasi owner baru</p>
</div>

@if ($verifications->isEmpty())
    <div class="bg-white border border-outline-variant/20 p-8 text-center mb-stack-lg">
        <span class="material-symbols-outlined text-4xl text-on-surface-variant block mb-2">verified_user</span>
        <p class="text-on-surface-variant">Tidak ada verifikasi tertunda.</p>
    </div>
@else
    <div class="grid gap-gutter mb-stack-lg">
        @foreach ($verifications as $v)
            <div class="bg-white border border-outline-variant/20 p-stack-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold">
                        {{ substr($v->user->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-body-md text-body-md font-bold text-primary">{{ $v->user->name }}</p>
                        <p class="font-technical-mono text-technical-mono text-on-surface-variant text-sm">{{ $v->user->email }}</p>
                        <p class="text-xs text-on-surface-variant mt-1">Diminta {{ $v->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex gap-3 w-full sm:w-auto">
                    <form action="{{ route('admin.verifications.verify', $v) }}" method="POST" class="flex-1 sm:flex-initial">
                        @csrf
                        @method('PUT')
                        <button type="submit" onclick="return confirm('Verify this owner?')"
                            class="w-full sm:w-auto bg-primary text-on-primary px-6 py-3 rounded font-label-caps text-label-caps hover:bg-primary-container transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">check</span>
                            Setujui
                        </button>
                    </form>
                    <form action="{{ route('admin.verifications.reject', $v) }}" method="POST" class="flex-1 sm:flex-initial">
                        @csrf
                        @method('PUT')
                        <button type="submit" onclick="return confirm('Reject this verification?')"
                            class="w-full sm:w-auto border-2 border-error text-error px-6 py-3 rounded font-label-caps text-label-caps hover:bg-error hover:text-on-error transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">close</span>
                            Tolak
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

@if ($history->isNotEmpty())
    <div class="bg-white border border-outline-variant/20 shadow-sm overflow-hidden">
        <div class="p-stack-md border-b border-outline-variant/10">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Riwayat Verifikasi</h2>
        </div>
        <table class="w-full text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Pengguna</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Status</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Diverifikasi Oleh</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-right">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                @foreach ($history as $h)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-4 font-body-md text-body-md">{{ $h->user->name }}</td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded text-xs font-label-caps tracking-wider
                                @if($h->status === 'verified') bg-secondary/20 text-secondary
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ ucfirst($h->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-on-surface-variant">{{ $h->verifier->name ?? '-' }}</td>
                        <td class="p-4 text-right font-technical-mono text-technical-mono text-on-surface-variant">{{ $h->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
