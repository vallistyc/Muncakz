<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Booking $booking)
    {
        Gate::authorize('update', $booking);
        $data = $request->validated();
        $path = $data['proof']->store('payments', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        try {
            DB::transaction(function () use ($request, $booking, $data, $path): void {
                $lockedBooking = Booking::query()
                    ->whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBooking->status !== Booking::MENUNGGU_PEMBAYARAN) {
                    throw ValidationException::withMessages([
                        'proof' => 'Booking ini tidak sedang menunggu pembayaran.',
                    ]);
                }

                $lockedBooking->payments()->create([
                    'user_id' => $request->user()->id,
                    'amount' => $data['amount'],
                    'paid_at' => $data['paid_at'],
                    'proof_path' => $path,
                    'status' => Payment::MENUNGGU,
                ]);
                $lockedBooking->update(['status' => Booking::MENUNGGU_VERIFIKASI]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        return redirect()
            ->route('pendaki.bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi.');
    }
}
