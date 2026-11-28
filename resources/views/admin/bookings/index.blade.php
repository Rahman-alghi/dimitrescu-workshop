@extends('layouts.admin')

@section('title', 'Booking')
@section('page_title', 'Booking')

@section('content')
<div class="mb-stack-lg">
    <p class="font-label-caps text-label-caps text-on-surface-variant">Catatan booking servis — komunikasi melalui WhatsApp</p>
</div>

<div class="bg-white border border-outline-variant/20 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Pelanggan</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Servis</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Tanggal</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant text-center">Status</th>
                    <th class="p-4 font-label-caps text-label-caps text-on-surface-variant">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/5">
                @foreach ($bookings as $booking)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-4 font-body-md text-body-md font-bold text-primary">{{ $booking->user->name }}</td>
                        <td class="p-4 text-on-surface-variant">{{ $booking->service_type }}</td>
                        <td class="p-4 font-technical-mono text-technical-mono">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} {{ $booking->booking_time ? $booking->booking_time : '' }}</td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded text-xs font-label-caps tracking-wider
                                @if($booking->status === 'confirmed') bg-secondary/20 text-secondary
                                @elseif($booking->status === 'completed') bg-green-100 text-green-700
                                @elseif($booking->status === 'cancelled') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-on-surface-variant text-sm">{{ $booking->notes ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if ($bookings->hasPages())
    <div class="mt-stack-md">{{ $bookings->links() }}</div>
@endif
@endsection
