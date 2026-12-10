<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * @param array{
     *     trip_id: int,
     *     contact_phone: string,
     *     notes?: string|null,
     *     participants: array<int, array{name: string, gender: string, birth_date: string, phone: string, emergency_contact: string}>
     * } $data
     */
    public function book(array $data, int $userId): Booking
    {
        return DB::transaction(function () use ($data, $userId): Booking {
            $trip = Trip::query()->whereKey($data['trip_id'])->lockForUpdate()->firstOrFail();
            $participantCount = \count($data['participants']);

            if ($trip->status !== Trip::BUKA || $trip->departure_date->lt(today()->addDays(2))) {
                throw ValidationException::withMessages([
                    'trip_id' => 'Trip ini sudah tidak menerima booking.',
                ]);
            }

            if ($trip->remainingQuota() < $participantCount) {
                throw ValidationException::withMessages([
                    'participants' => 'Kuota tidak mencukupi. Sisa kuota: '.$trip->remainingQuota(),
                ]);
            }

            $booking = $trip->bookings()->create([
                'code' => Booking::generateCode(),
                'user_id' => $userId,
                'participants_count' => $participantCount,
                'price_per_person' => $trip->price,
                'total_price' => $trip->price * $participantCount,
                'contact_phone' => $data['contact_phone'],
                'notes' => $data['notes'] ?? null,
                'status' => Booking::MENUNGGU_PEMBAYARAN,
            ]);

            $booking->participants()->createMany($data['participants']);

            $trip->increment('booked_count', $participantCount);
            if ($trip->remainingQuota() === 0) {
                $trip->update(['status' => Trip::PENUH]);
            }

            return $booking;
        });
    }
}
