<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with(['booking.trip', 'booking.user'])
            ->when(
                $request->status ?? null,
                fn ($q, $v) => $q->where('status', $v),
                fn ($q)     => $q->where('status', Payment::MENUNGGU)
            )
            ->oldest()
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.payments.index', compact('payments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'action' => ['required', 'in:terima,tolak'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $payment) {
            if ($request->action === 'terima') {
                $payment->update([
                    'status'      => Payment::DITERIMA,
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'note'        => $request->note,
                ]);
                $payment->booking->update(['status' => Booking::TERKONFIRMASI]);
            } else {
                $payment->update([
                    'status'      => Payment::DITOLAK,
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'note'        => $request->note,
                ]);
                $payment->booking->update(['status' => Booking::MENUNGGU_PEMBAYARAN]);
            }
        });

        return redirect()->route('pengelola.payments.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }
}
