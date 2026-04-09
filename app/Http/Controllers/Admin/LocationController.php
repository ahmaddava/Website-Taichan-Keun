<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = \App\Models\Location::latest()->paginate(10);
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'google_maps_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        \App\Models\Location::create($validated);

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi berhasil ditambahkan!');
    }

    public function edit(\App\Models\Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, \App\Models\Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'google_maps_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        $location->update($validated);

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function destroy(\App\Models\Location $location)
    {
        if ($location->orders()->count() > 0) {
            return redirect()->back()->with('error', 'Lokasi tidak bisa dihapus karena memiliki data pesanan.');
        }

        $location->delete();

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi berhasil dihapus!');
    }
}
