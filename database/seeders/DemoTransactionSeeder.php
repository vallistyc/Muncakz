<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Gear;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use App\Services\BookingService;
use App\Services\CancellationService;
use App\Services\RentalService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoTransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (Booking::exists()) {
            return;
        }

        $proof = file_get_contents(public_path('demo/payment-proof.svg'));
        if (! is_string($proof) || ! Storage::disk('public')->put('payments/demo-proof.svg', $proof)) {
            throw new RuntimeException('Bukti pembayaran demo gagal disimpan.');
        }

        $hiker = User::where('email', 'pendaki@opentrip.test')->firstOrFail();
        $secondHiker = User::where('email', 'pendaki2@opentrip.test')->firstOrFail();
        $manager = User::whereHas('role', fn ($query) => $query->where('name', Role::PENGELOLA))->firstOrFail();
        $trips = Trip::orderBy('departure_date')->take(4)->get();

        if ($trips->count() < 4 || $trips[3]->departure_date->lt(today()->addDays(14))) {
            throw new RuntimeException('Empat trip demo diperlukan; trip keempat harus berangkat setidaknya 14 hari lagi.');
        }

        $bookingService = app(BookingService::class);
        $rentalService = app(RentalService::class);
        $cancellationService = app(CancellationService::class);
        $participants = fn (int $count): array => collect(range(1, $count))
            ->map(fn (int $number): array => [
                'name' => 'Peserta '.$number,
                'gender' => $number % 2 === 1 ? 'L' : 'P',
                'birth_date' => '1999-05-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'phone' => '08111111111',
                'emergency_contact' => 'Keluarga 08222222222',
            ])
            ->all();
        $book = function (User $user, Trip $trip, int $count) use ($bookingService, $participants): Booking {
            return $bookingService->book([
                'trip_id' => $trip->id,
                'contact_phone' => $user->phone ?? '081234567890',
                'participants' => $participants($count),
            ], $user->id);
        };
        $recordPayment = function (Booking $booking, User $user, string $status) use ($manager): void {
            $booking->payments()->create([
                'user_id' => $user->id,
                'amount' => $booking->total_price,
                'paid_at' => now()->subDays(2),
                'proof_path' => 'payments/demo-proof.svg',
                'status' => $status,
                'verified_by' => $status === Payment::MENUNGGU ? null : $manager->id,
                'verified_at' => $status === Payment::MENUNGGU ? null : now()->subDay(),
            ]);
        };

        $confirmedBooking = $book($hiker, $trips[0], 2);
        $recordPayment($confirmedBooking, $hiker, Payment::DITERIMA);
        $confirmedBooking->update(['status' => Booking::TERKONFIRMASI]);

        $verificationBooking = $book($hiker, $trips[1], 1);
        $recordPayment($verificationBooking, $hiker, Payment::MENUNGGU);
        $verificationBooking->update(['status' => Booking::MENUNGGU_VERIFIKASI]);

        $book($secondHiker, $trips[2], 3);

        $cancelledBooking = $book($secondHiker, $trips[3], 2);
        $recordPayment($cancelledBooking, $secondHiker, Payment::DITERIMA);
        $cancelledBooking->update(['status' => Booking::TERKONFIRMASI]);
        $submittedCancellation = $cancellationService->submit(
            $cancelledBooking,
            $secondHiker,
            'Contoh pembatalan demo setelah pembayaran diterima.'
        );
        $cancellationService->approve($submittedCancellation, $manager);

        $pendingCancellationBooking = $book($hiker, $trips[3], 1);
        $recordPayment($pendingCancellationBooking, $hiker, Payment::DITERIMA);
        $pendingCancellationBooking->update(['status' => Booking::TERKONFIRMASI]);
        $cancellationService->submit(
            $pendingCancellationBooking,
            $hiker,
            'Contoh pengajuan pembatalan yang menunggu persetujuan.'
        );

        $tent = Gear::where('name', 'Tenda Dome 4P')->firstOrFail();
        $carrier = Gear::where('name', 'Carrier 60L')->firstOrFail();

        $returnedRental = $rentalService->create($hiker, [
            'start_date' => today()->subDays(10)->toDateString(),
            'end_date' => today()->subDays(7)->toDateString(),
            'items' => [
                ['gear_id' => $tent->id, 'qty' => 1],
                ['gear_id' => $carrier->id, 'qty' => 2],
            ],
        ]);
        $rentalService->approve($returnedRental, $manager);
        $rentalService->returnGear($returnedRental, $manager, [
            'returned_at' => today()->toDateString(),
            'condition' => 'baik',
            'damage_fee' => 0,
        ]);

        $activeRental = $rentalService->create($hiker, [
            'start_date' => today()->subDay()->toDateString(),
            'end_date' => today()->addDays(3)->toDateString(),
            'items' => [['gear_id' => $tent->id, 'qty' => 1]],
        ]);
        $rentalService->approve($activeRental, $manager);

        $rentalService->create($secondHiker, [
            'start_date' => today()->addDays(5)->toDateString(),
            'end_date' => today()->addDays(7)->toDateString(),
            'items' => [['gear_id' => $carrier->id, 'qty' => 1]],
        ]);
    }
}
