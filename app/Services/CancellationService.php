<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancellationService
{
    public function submit(Booking $booking, User $hiker, string $reason): Cancellation
    {
        return DB::transaction(function () use ($booking, $hiker, $reason): Cancellation {
            $booking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $booking->status === Booking::DIBATALKAN
                || $booking->cancellation()->exists()
            ) {
                throw ValidationException::withMessages([
                    'reason' => 'Booking ini sudah dibatalkan atau memiliki pengajuan.',
                ]);
            }

            $trip = Trip::query()
                ->whereKey($booking->trip_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($trip->departure_date->lte(today())) {
                throw ValidationException::withMessages([
                    'reason' => 'Pembatalan tidak dapat diajukan setelah tanggal keberangkatan.',
                ]);
            }

            $daysBefore = (int) CarbonImmutable::today()
                ->diffInDays(CarbonImmutable::parse($trip->departure_date), false);
            $refundPercent = match (true) {
                $daysBefore >= 14 => 100,
                $daysBefore >= 7 => 50,
                default => 0,
            };
            $paidAmount = (int) $booking->payments()
                ->where('status', Payment::DITERIMA)
                ->sum('amount');

            return $booking->cancellation()->create([
                'user_id' => $hiker->id,
                'reason' => $reason,
                'days_before' => $daysBefore,
                'refund_percent' => $refundPercent,
                'refund_amount' => (int) round($paidAmount * $refundPercent / 100),
                'status' => Cancellation::DIAJUKAN,
            ]);
        });
    }

    public function approve(Cancellation $cancellation, User $manager): void
    {
        DB::transaction(function () use ($cancellation, $manager): void {
            $cancellation = Cancellation::query()
                ->whereKey($cancellation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cancellation->status !== Cancellation::DIAJUKAN) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $booking = Booking::query()
                ->whereKey($cancellation->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status === Booking::DIBATALKAN) {
                throw ValidationException::withMessages([
                    'decision' => 'Booking ini sudah dibatalkan.',
                ]);
            }

            $trip = Trip::query()
                ->whereKey($booking->trip_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($trip->booked_count < $booking->participants_count) {
                throw ValidationException::withMessages([
                    'decision' => 'Jumlah kuota terpakai tidak konsisten dengan booking.',
                ]);
            }

            $cancellation->update([
                'status' => Cancellation::DISETUJUI,
                'processed_by' => $manager->id,
                'processed_at' => now(),
            ]);
            $booking->update(['status' => Booking::DIBATALKAN]);
            $trip->decrement('booked_count', $booking->participants_count);

            if ($trip->status === Trip::PENUH) {
                $trip->update(['status' => Trip::BUKA]);
            }
        });
    }

    public function reject(Cancellation $cancellation, User $manager, string $note): void
    {
        DB::transaction(function () use ($cancellation, $manager, $note): void {
            $cancellation = Cancellation::query()
                ->whereKey($cancellation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cancellation->status !== Cancellation::DIAJUKAN) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $cancellation->update([
                'status' => Cancellation::DITOLAK,
                'processed_by' => $manager->id,
                'processed_at' => now(),
                'note' => $note,
            ]);
        });
    }
}
