<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        DB::transaction(function () use ($request, $booking) {
            $path = $request->file('proof')->store('payments', 'public');

            Payment::create([
                'booking_id' => $booking->id,
                'user_id'    => auth()->id(),
                'amount'     => $request->amount,
                'paid_at'    => $request->paid_at,
                'proof_path' => $path,
                'status'     => Payment::MENUNGGU,
            ]);

            $booking->update(['status' => Booking::MENUNGGU_VERIFIKASI]);
        });

        return redirect()->route('pendaki.bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi.');
    }
}
