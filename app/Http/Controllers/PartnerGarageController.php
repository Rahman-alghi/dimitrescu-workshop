<?php

namespace App\Http\Controllers;

use App\Models\PartnerGarage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerGarageController extends Controller
{
    public function index()
    {
        $garages = PartnerGarage::latest()->paginate(10);
        $totalActive = PartnerGarage::where('status', 'active')->count();
        $totalInactive = PartnerGarage::where('status', 'inactive')->count();

        return view('admin.bengkel.index', compact('garages', 'totalActive', 'totalInactive'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'latitude' => 'nullable|string|max:20',
            'longitude' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('garages', 'public');
        }

        PartnerGarage::create($validated);

        return redirect()->route('admin.bengkel.index')
            ->with('success', 'Partner garage berhasil ditambahkan.');
    }

    public function edit(PartnerGarage $bengkel)
    {
        return view('admin.bengkel.edit', compact('bengkel'));
    }

    public function update(Request $request, PartnerGarage $bengkel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'latitude' => 'nullable|string|max:20',
            'longitude' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validated['name'] !== $bengkel->name) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        }

        if ($request->hasFile('image')) {
            if ($bengkel->image && Storage::disk('public')->exists($bengkel->image)) {
                Storage::disk('public')->delete($bengkel->image);
            }
            $validated['image'] = $request->file('image')->store('garages', 'public');
        } else {
            unset($validated['image']);
        }

        $bengkel->update($validated);

        return redirect()->route('admin.bengkel.index')
            ->with('success', 'Partner garage berhasil diperbarui.');
    }

    public function destroy(PartnerGarage $bengkel)
    {
        if ($bengkel->image && Storage::disk('public')->exists($bengkel->image)) {
            Storage::disk('public')->delete($bengkel->image);
        }
        $bengkel->delete();
        return redirect()->route('admin.bengkel.index')
            ->with('success', 'Partner garage berhasil dihapus.');
    }
}
