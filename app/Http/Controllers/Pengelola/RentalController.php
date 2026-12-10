<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Services\RentalService;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Rental::DIAJUKAN);
        $rentals = Rental::query()
            ->with(['user', 'items.gear'])
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->oldest()
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.rentals.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        $rental->load(['user', 'items.gear', 'gearReturn.receiver', 'approver']);

        return view('pengelola.rentals.show', compact('rental'));
    }

    public function update(Request $request, Rental $rental, RentalService $service)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:setuju,tolak'],
            'note' => ['nullable', 'required_if:decision,tolak', 'string', 'max:255'],
        ], [
            'note.required_if' => 'Catatan wajib diisi saat menolak pengajuan sewa.',
        ]);

        if ($data['decision'] === 'setuju') {
            $service->approve($rental, $request->user());
        } else {
            $service->reject($rental, $request->user(), $data['note']);
        }

        return redirect()
            ->route('pengelola.rentals.show', $rental)
            ->with('success', 'Pengajuan sewa berhasil diproses.');
    }
}
