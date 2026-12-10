<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Gear;
use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function trips(Request $request)
    {
        $trips = Trip::with('mountain')
            ->whereIn('status', [Trip::BUKA, Trip::PENUH])
            ->whereDate('departure_date', '>=', today())
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($v) . '%']))
            ->when($request->mountain_id, fn ($q, $v) => $q->where('mountain_id', $v))
            ->when($request->bulan, fn ($q, $v) => $q->whereMonth('departure_date', $v))
            ->orderBy('departure_date')
            ->paginate(12)
            ->withQueryString();

        $mountains = Mountain::orderBy('name')->get();

        return view('guest.trips', compact('trips', 'mountains'));
    }

    public function trip(Trip $trip)
    {
        $trip->load('mountain');
        return view('guest.trip', compact('trip'));
    }

    public function mountains(Request $request)
    {
        $mountains = Mountain::withCount('trips')
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($v) . '%']))
            ->orderByDesc('trips_count')
            ->paginate(12)
            ->withQueryString();

        return view('guest.mountains', compact('mountains'));
    }

    public function mountain(Mountain $mountain)
    {
        $mountain->load(['trips' => fn ($q) => $q->whereIn('status', [Trip::BUKA, Trip::PENUH])->orderBy('departure_date')]);
        return view('guest.mountain', compact('mountain'));
    }

    public function gears(Request $request)
    {
        $categories = Gear::select('category')->distinct()->orderBy('category')->pluck('category');

        $gears = Gear::query()
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($v) . '%']))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('guest.gears', compact('gears', 'categories'));
    }
}
