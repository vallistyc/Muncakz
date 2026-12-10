<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRentalRequest;
use App\Models\Gear;
use App\Models\Rental;
use App\Services\RentalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $rentals = $request->user()
            ->rentals()
            ->with('items.gear')
            ->latest()
            ->paginate(10);

        return view('pendaki.rentals.index', compact('rentals'));
    }

    public function create()
    {
        $gears = Gear::query()
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'price_per_day', 'stock', 'category']);

        return view('pendaki.rentals.create', compact('gears'));
    }

    public function store(StoreRentalRequest $request, RentalService $service)
    {
        $rental = $service->create($request->user(), $request->validated());

        return redirect()
            ->route('pendaki.rentals.show', $rental)
            ->with('success', 'Pengajuan sewa berhasil. Stok akan berkurang setelah disetujui.');
    }

    public function show(Rental $rental)
    {
        Gate::authorize('view', $rental);
        $rental->load(['items.gear', 'gearReturn.receiver']);

        return view('pendaki.rentals.show', compact('rental'));
    }
}
