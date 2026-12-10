<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\GearReturn;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $rentals = Rental::with(['user', 'items.gear'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.rentals.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        $rental->load(['user', 'items.gear', 'gearReturn.receiver', 'approver']);
        return view('pengelola.rentals.show', compact('rental'));
    }

    public function update(Request $request, Rental $rental)
    {
        $request->validate([
            'action'    => ['required', 'in:setujui,tolak,catat_kembali'],
            'note'      => ['nullable', 'string', 'max:255'],
            // untuk catat_kembali
            'returned_at'  => ['required_if:action,catat_kembali', 'date'],
            'condition'    => ['required_if:action,catat_kembali', 'string', 'max:20'],
            'late_days'    => ['nullable', 'integer', 'min:0'],
            'damage_fee'   => ['nullable', 'integer', 'min:0'],
            'late_fee'     => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $rental) {
            if ($request->action === 'setujui') {
                $rental->update([
                    'status'      => Rental::DISETUJUI,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'note'        => $request->note,
                ]);
            } elseif ($request->action === 'tolak') {
                // kembalikan stok
                foreach ($rental->items as $item) {
                    $item->gear->increment('stock', $item->qty);
                }
                $rental->update([
                    'status' => Rental::DITOLAK,
                    'note'   => $request->note,
                ]);
            } elseif ($request->action === 'catat_kembali') {
                $lateDays  = (int) $request->late_days;
                $damageFee = (int) $request->damage_fee;
                $lateFee   = (int) $request->late_fee;

                GearReturn::create([
                    'rental_id'   => $rental->id,
                    'received_by' => auth()->id(),
                    'returned_at' => $request->returned_at,
                    'condition'   => $request->condition,
                    'late_days'   => $lateDays,
                    'damage_fee'  => $damageFee,
                    'late_fee'    => $lateFee,
                    'fine_amount' => $damageFee + $lateFee,
                    'note'        => $request->note,
                ]);

                // kembalikan stok
                foreach ($rental->items as $item) {
                    $item->gear->increment('stock', $item->qty);
                }

                $rental->update(['status' => Rental::DIKEMBALIKAN]);
            }
        });

        return redirect()->route('pengelola.rentals.index')
            ->with('success', 'Status sewa berhasil diperbarui.');
    }
}
