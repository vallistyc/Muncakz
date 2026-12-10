<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGearReturnRequest;
use App\Models\Rental;
use App\Services\RentalService;

class GearReturnController extends Controller
{
    public function create(Rental $rental)
    {
        if ($rental->status !== Rental::DISETUJUI) {
            return redirect()
                ->route('pengelola.rentals.show', $rental)
                ->with('error', 'Hanya sewa yang sedang berjalan yang dapat dikembalikan.');
        }

        $rental->load(['items.gear', 'user']);

        return view('pengelola.rentals.return', compact('rental'));
    }

    public function store(
        StoreGearReturnRequest $request,
        Rental $rental,
        RentalService $service
    ) {
        $gearReturn = $service->returnGear(
            $rental,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('pengelola.rentals.show', $rental)
            ->with('success', 'Pengembalian dicatat. Total denda: Rp '.number_format($gearReturn->fine_amount, 0, ',', '.').'.');
    }
}
