<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingParticipant;
use App\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function book(array $data, int $userId): Booking
    {
        return DB::transaction(function () use ($data, $userId) {
            /** @var Trip $trip */
            $trip = Trip::lockForUpdate()->findOrFail($data['trip_id']);

            $count = count($data['participants']);

            if ($trip->status === Trip::DITUTUP) {
                throw ValidationException::withMessages([
                    'trip_id' => 'Trip ini sudah ditutup.',
                ]);
            }

            if ($trip->departure_date->diffInDays(today()) < 0 && abs($trip->departure_date->diffInDays(today())) < 2) {
                throw ValidationException::withMessages([
                    'trip_id' => 'Trip berangkat kurang dari H-2, tidak bisa dipesan.',
                ]);
            }

            if ($trip->remainingQuota() < $count) {
                throw ValidationException::withMessages([
                    'trip_id' => 'Kuota tidak mencukupi. Sisa kuota: ' . $trip->remainingQuota(),
                ]);
            }

            $booking = Booking::create([
                'code'               => Booking::generateCode(),
                'user_id'            => $userId,
                'trip_id'            => $trip->id,
                'participants_count' => $count,
                'price_per_person'   => $trip->price,
                'total_price'        => $trip->price * $count,
                'contact_phone'      => $data['contact_phone'],
                'notes'              => $data['notes'] ?? null,
                'status'             => Booking::MENUNGGU_PEMBAYARAN,
            ]);

            foreach ($data['participants'] as $p) {
                BookingParticipant::create([
                    'booking_id'        => $booking->id,
                    'name'              => $p['name'],
                    'gender'            => $p['gender'],
                    'birth_date'        => $p['birth_date'],
                    'phone'             => $p['phone'],
                    'emergency_contact' => $p['emergency_contact'],
                ]);
            }

            $trip->increment('booked_count', $count);

            if ($trip->booked_count >= $trip->quota) {
                $trip->update(['status' => Trip::PENUH]);
            }

            return $booking;
        });
    }
}
