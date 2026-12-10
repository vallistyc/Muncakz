<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Payment::MENUNGGU);
        $payments = Payment::query()
            ->with(['booking.trip.mountain', 'booking.user'])
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->oldest()
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.payments.index', compact('payments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:terima,tolak'],
            'note' => ['nullable', 'required_if:decision,tolak', 'string', 'max:255'],
        ], [
            'note.required_if' => 'Catatan wajib diisi saat menolak pembayaran.',
        ]);

        DB::transaction(function () use ($request, $payment, $data): void {
            $payment = Payment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();
            $booking = Booking::query()
                ->whereKey($payment->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $payment->status !== Payment::MENUNGGU
                || $booking->status !== Booking::MENUNGGU_VERIFIKASI
            ) {
                throw ValidationException::withMessages([
                    'decision' => 'Pembayaran ini sudah diproses atau booking bukan antrean verifikasi.',
                ]);
            }

            if (
                $data['decision'] === 'terima'
                && $booking->payments()->where('status', Payment::DITERIMA)->exists()
            ) {
                throw ValidationException::withMessages([
                    'decision' => 'Booking ini sudah memiliki pembayaran yang diterima.',
                ]);
            }

            $accepted = $data['decision'] === 'terima';
            $payment->update([
                'status' => $accepted ? Payment::DITERIMA : Payment::DITOLAK,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'note' => $data['note'] ?? null,
            ]);
            $booking->update([
                'status' => $accepted
                    ? Booking::TERKONFIRMASI
                    : Booking::MENUNGGU_PEMBAYARAN,
            ]);
        });

        return redirect()
            ->route('pengelola.payments.index')
            ->with('success', 'Pembayaran berhasil diproses.');
    }
}
