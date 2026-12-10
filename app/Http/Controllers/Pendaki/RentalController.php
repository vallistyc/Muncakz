<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRentalRequest;
use App\Models\Gear;
use App\Models\Rental;
use App\Models\RentalItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pendaki.rentals.index', compact('rentals'));
    }

    public function create()
    {
        $gears = Gear::where('stock', '>', 0)->orderBy('category')->orderBy('name')->get();
        return view('pendaki.rentals.create', compact('gears'));
    }

    public function store(StoreRentalRequest $request)
    {
        $rental = DB::transaction(function () use ($request) {
            $days = (int) now()->parse($request->start_date)->diffInDays($request->end_date) + 1;
            $total = 0;
            $items = [];

            foreach ($request->items as $item) {
                $gear = Gear::lockForUpdate()->findOrFail($item['gear_id']);

                if ($gear->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$gear->name} tidak mencukupi (tersedia: {$gear->stock}).",
                    ]);
                }

                $subtotal = $gear->price_per_day * $item['qty'] * $days;
                $total += $subtotal;

                $items[] = [
                    'gear_id'      => $gear->id,
                    'qty'          => $item['qty'],
                    'price_per_day' => $gear->price_per_day,
                    'subtotal'     => $subtotal,
                ];

                $gear->decrement('stock', $item['qty']);
            }

            $rental = Rental::create([
                'code'       => Rental::generateCode(),
                'user_id'    => auth()->id(),
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'days'       => $days,
                'total_price' => $total,
                'status'     => Rental::DIAJUKAN,
            ]);

            foreach ($items as $i) {
                $rental->items()->create($i);
            }

            return $rental;
        });

        return redirect()->route('pendaki.rentals.show', $rental)
            ->with('success', 'Pengajuan sewa berhasil. Menunggu persetujuan.');
    }

    public function show(Rental $rental)
    {
        Gate::authorize('view', $rental);
        $rental->load(['items.gear', 'gearReturn']);
        return view('pendaki.rentals.show', compact('rental'));
    }
}
