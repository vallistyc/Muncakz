<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $trips = Trip::with('mountain')
            ->where('status', Trip::BUKA)
            ->whereDate('departure_date', '>=', today())
            ->orderBy('departure_date')
            ->limit(6)
            ->get();

        $mountains = Mountain::withCount('trips')
            ->orderByDesc('trips_count')
            ->limit(4)
            ->get();

        return view('guest.home', compact('trips', 'mountains'));
    }
}
