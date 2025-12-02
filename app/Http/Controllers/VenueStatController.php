<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VenueStat;
use Illuminate\Http\Request;

class VenueStatController extends Controller
{
    public function index()
    {
        $venueStats = VenueStat::orderBy('created_at', 'desc')->get();
        return view('admin.venue_stats.index', compact('venueStats'));
    }

    public function create()
    {
        return view('admin.venue_stats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'total_area' => 'required|string|max:255',
            'vehicle_parking' => 'required|string|max:255',
            'star_chefs' => 'required|string|max:255',
        ]);

        VenueStat::create($request->all());

        return redirect()->route('admin.venue_stats.index')->with('success', 'Venue Stats created successfully.');
    }

    public function edit(VenueStat $venue_stat)
    {
        return view('admin.venue_stats.edit', compact('venue_stat'));
    }

    public function update(Request $request, VenueStat $venue_stat)
    {
        $request->validate([
            'total_area' => 'required|string|max:255',
            'vehicle_parking' => 'required|string|max:255',
            'star_chefs' => 'required|string|max:255',
        ]);

        $venue_stat->update($request->all());

        return redirect()->route('admin.venue_stats.index')->with('success', 'Venue Stats updated successfully.');
    }

    public function destroy(VenueStat $venue_stat)
    {
        $venue_stat->delete();

        return redirect()->route('admin.venue_stats.index')->with('success', 'Venue Stats deleted successfully.');
    }
}
