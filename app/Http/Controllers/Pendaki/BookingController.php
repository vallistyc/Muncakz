<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Trip;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('trip.mountain')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pendaki.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $trip = Trip::findOrFail($request->trip_id);

        if ($trip->status === Trip::DITUTUP || $trip->status === Trip::SELESAI) {
            return redirect()->route('trips.show', $trip)->with('error', 'Trip ini tidak dapat dipesan.');
        }

        return view('pendaki.bookings.create', compact('trip'));
    }

    public function store(StoreBookingRequest $request, BookingService $service)
    {
        $booking = $service->book($request->validated(), auth()->id());

        return redirect()->route('pendaki.bookings.show', $booking)
            ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load(['trip.mountain', 'participants', 'payments', 'cancellation']);

        return view('pendaki.bookings.show', compact('booking'));
    }
}
