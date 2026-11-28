<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PartnerGarage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('service_type', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $bookings = $query->with('garage')->latest()->paginate(10)->withQueryString();

        $activeBookings = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $totalBookings = Booking::where('user_id', Auth::id())->count();

        return view('booking.index', compact('bookings', 'activeBookings', 'totalBookings'));
    }

    public function create()
    {
        $garages = PartnerGarage::where('status', 'active')->get();

        return view('booking.create', compact('garages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'partner_garage_id' => 'required|exists:partner_garages,id',
            'service_type' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $garage = PartnerGarage::findOrFail($validated['partner_garage_id']);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        $validated['booking_date'] = now()->toDateString();

        Booking::create($validated);

        $message = "Halo, saya *" . Auth::user()->name . "* ingin booking servis:\n";
        $message .= "- Layanan: " . $validated['service_type'] . "\n";
        $message .= "- Bengkel: " . $garage->name . "\n";
        if ($validated['notes']) {
            $message .= "- Catatan: " . $validated['notes'] . "\n";
        }
        $message .= "\nMohon infonya kak, terima kasih.";

        $waNumber = preg_replace('/[^0-9]/', '', $garage->phone);
        if (substr($waNumber, 0, 1) === '0') {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = "https://wa.me/" . $waNumber . "?text=" . urlencode($message);

        return redirect()->away($waUrl);
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking tidak bisa dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking dibatalkan.');
    }
}
