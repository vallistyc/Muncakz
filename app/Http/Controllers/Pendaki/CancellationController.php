<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cancellation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CancellationController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        $daysBefore = (int) now()->diffInDays($booking->trip->departure_date, false);
        $refundPercent = match (true) {
            $daysBefore >= 30 => 100,
            $daysBefore >= 14 => 75,
            $daysBefore >= 7  => 50,
            default            => 0,
        };

        Cancellation::create([
            'booking_id'     => $booking->id,
            'user_id'        => auth()->id(),
            'reason'         => $request->reason,
            'days_before'    => $daysBefore,
            'refund_percent' => $refundPercent,
            'refund_amount'  => (int) ($booking->total_price * $refundPercent / 100),
            'status'         => Cancellation::DIAJUKAN,
        ]);

        $booking->update(['status' => Booking::DIBATALKAN]);

        return redirect()->route('pendaki.bookings.show', $booking)
            ->with('success', 'Pengajuan pembatalan berhasil dikirim.');
    }
}
