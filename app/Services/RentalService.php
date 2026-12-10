<?php

namespace App\Services;

use App\Models\Gear;
use App\Models\GearReturn;
use App\Models\Rental;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalService
{
    /**
     * @param  array{start_date: string, end_date: string, items: array<int, array{gear_id: int, qty: int}>}  $data
     */
    public function create(User $user, array $data): Rental
    {
        return DB::transaction(function () use ($user, $data): Rental {
            $start = CarbonImmutable::parse($data['start_date'])->startOfDay();
            $end = CarbonImmutable::parse($data['end_date'])->startOfDay();
            $days = (int) $start->diffInDays($end, false) + 1;

            if ($days < 1 || $days > 14) {
                throw ValidationException::withMessages([
                    'end_date' => 'Lama sewa maksimal 14 hari.',
                ]);
            }

            $gearIds = collect($data['items'])
                ->pluck('gear_id')
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->sort()
                ->values();

            if ($gearIds->count() !== \count($data['items'])) {
                throw ValidationException::withMessages([
                    'items' => 'Alat yang sama hanya boleh dipilih satu kali.',
                ]);
            }

            $gears = Gear::query()
                ->whereIn('id', $gearIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($gears->count() !== $gearIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu alat yang dipilih sudah tidak tersedia.',
                ]);
            }

            $total = 0;
            $rentalItems = [];

            foreach ($data['items'] as $item) {
                $gear = $gears->get((int) $item['gear_id']);
                $quantity = (int) $item['qty'];

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah setiap alat minimal satu.',
                    ]);
                }

                if ($gear->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$gear->name} saat ini hanya {$gear->stock}.",
                    ]);
                }

                $subtotal = $gear->price_per_day * $quantity * $days;
                $total += $subtotal;
                $rentalItems[] = [
                    'gear_id' => $gear->id,
                    'qty' => $quantity,
                    'price_per_day' => $gear->price_per_day,
                    'subtotal' => $subtotal,
                ];
            }

            $rental = $user->rentals()->create([
                'code' => Rental::generateCode(),
                'start_date' => $start,
                'end_date' => $end,
                'days' => $days,
                'total_price' => $total,
                'status' => Rental::DIAJUKAN,
            ]);

            $rental->items()->createMany($rentalItems);

            return $rental;
        });
    }

    public function approve(Rental $rental, User $manager): void
    {
        DB::transaction(function () use ($rental, $manager): void {
            $rental = Rental::query()
                ->whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status !== Rental::DIAJUKAN) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan sewa ini sudah diproses.',
                ]);
            }

            $items = $rental->items()->orderBy('gear_id')->get();
            $gearIds = $items->pluck('gear_id')->unique()->sort()->values();
            $gears = Gear::query()
                ->whereIn('id', $gearIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $gear = $gears->get($item->gear_id);
                if (! $gear || $gear->stock < $item->qty) {
                    $name = $gear?->name ?? 'Alat';
                    $stock = $gear?->stock ?? 0;
                    throw ValidationException::withMessages([
                        'decision' => "Stok {$name} tidak cukup (tersisa {$stock}).",
                    ]);
                }
            }

            foreach ($items as $item) {
                $gears->get($item->gear_id)->decrement('stock', $item->qty);
            }

            $rental->update([
                'status' => Rental::DISETUJUI,
                'approved_by' => $manager->id,
                'approved_at' => now(),
            ]);
        });
    }

    public function reject(Rental $rental, User $manager, string $note): void
    {
        DB::transaction(function () use ($rental, $manager, $note): void {
            $rental = Rental::query()
                ->whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status !== Rental::DIAJUKAN) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan sewa ini sudah diproses.',
                ]);
            }

            $rental->update([
                'status' => Rental::DITOLAK,
                'approved_by' => $manager->id,
                'approved_at' => now(),
                'note' => $note,
            ]);
        });
    }

    /**
     * @param  array{returned_at: string, condition: string, damage_fee?: int|null, note?: string|null}  $data
     */
    public function returnGear(Rental $rental, User $manager, array $data): GearReturn
    {
        return DB::transaction(function () use ($rental, $manager, $data): GearReturn {
            $rental = Rental::query()
                ->whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($rental->status !== Rental::DISETUJUI) {
                throw ValidationException::withMessages([
                    'returned_at' => 'Hanya sewa yang sedang berjalan yang bisa dikembalikan.',
                ]);
            }

            $items = $rental->items()->orderBy('gear_id')->get();
            $gearIds = $items->pluck('gear_id')->unique()->sort()->values();
            $gears = Gear::query()
                ->whereIn('id', $gearIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($gears->count() !== $gearIds->count()) {
                throw ValidationException::withMessages([
                    'returned_at' => 'Data alat pada sewa ini tidak lengkap.',
                ]);
            }

            $returnedAt = CarbonImmutable::parse($data['returned_at'])->startOfDay();
            $startAt = CarbonImmutable::parse($rental->start_date)->startOfDay();
            $dueAt = CarbonImmutable::parse($rental->end_date)->startOfDay();

            if ($returnedAt->lt($startAt)) {
                throw ValidationException::withMessages([
                    'returned_at' => 'Tanggal pengembalian tidak boleh sebelum awal masa sewa.',
                ]);
            }

            $lateDays = max(0, (int) $dueAt->diffInDays($returnedAt, false));
            $dailyValue = $items->sum(fn ($item): int => $item->price_per_day * $item->qty);
            $lateFee = $lateDays * $dailyValue;
            $damageFee = (int) ($data['damage_fee'] ?? 0);

            foreach ($items as $item) {
                $gears->get($item->gear_id)->increment('stock', $item->qty);
            }

            $gearReturn = $rental->gearReturn()->create([
                'received_by' => $manager->id,
                'returned_at' => $returnedAt,
                'late_days' => $lateDays,
                'condition' => $data['condition'],
                'damage_fee' => $damageFee,
                'late_fee' => $lateFee,
                'fine_amount' => $damageFee + $lateFee,
                'note' => $data['note'] ?? null,
            ]);

            $rental->update(['status' => Rental::DIKEMBALIKAN]);

            return $gearReturn;
        });
    }
}
