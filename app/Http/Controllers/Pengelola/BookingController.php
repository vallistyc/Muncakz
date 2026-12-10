<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['trip.mountain', 'user'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->trip_id, fn ($q, $v) => $q->where('trip_id', $v))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load(['trip.mountain', 'user', 'participants', 'payments', 'cancellation']);

        return view('pengelola.bookings.show', compact('booking'));
    }
}
