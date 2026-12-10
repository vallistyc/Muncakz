<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $trips = Trip::with('mountain')
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($v) . '%']))
            ->when($request->mountain_id, fn ($q, $v) => $q->where('mountain_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('departure_date')
            ->paginate(10)
            ->withQueryString();

        $mountains = Mountain::orderBy('name')->get();

        return view('pengelola.trips.index', compact('trips', 'mountains'));
    }

    public function create()
    {
        $mountains = Mountain::orderBy('name')->get();
        return view('pengelola.trips.create', compact('mountains'));
    }

    public function store(StoreTripRequest $request)
    {
        Trip::create($request->validated());
        return redirect()->route('pengelola.trips.index')
            ->with('success', 'Trip berhasil ditambahkan.');
    }

    public function show(Trip $trip)
    {
        $trip->load(['mountain', 'bookings.user']);
        return view('pengelola.trips.show', compact('trip'));
    }

    public function edit(Trip $trip)
    {
        $mountains = Mountain::orderBy('name')->get();
        return view('pengelola.trips.edit', compact('trip', 'mountains'));
    }

    public function update(UpdateTripRequest $request, Trip $trip)
    {
        $trip->update($request->validated());

        // Sinkronkan status berdasarkan booked_count
        if ($trip->booked_count >= $trip->quota && $trip->status === Trip::BUKA) {
            $trip->update(['status' => Trip::PENUH]);
        } elseif ($trip->status === Trip::PENUH && $trip->booked_count < $trip->quota) {
            $trip->update(['status' => Trip::BUKA]);
        }

        return redirect()->route('pengelola.trips.index')
            ->with('success', 'Trip berhasil diperbarui.');
    }

    public function destroy(Trip $trip)
    {
        if ($trip->bookings()->exists()) {
            return back()->with('error', 'Trip tidak bisa dihapus karena sudah ada booking.');
        }

        $trip->delete();
        return redirect()->route('pengelola.trips.index')
            ->with('success', 'Trip berhasil dihapus.');
    }
}
