<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Cancellation;
use Illuminate\Http\Request;

class CancellationController extends Controller
{
    public function index(Request $request)
    {
        $cancellations = Cancellation::with(['booking.trip', 'requester'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.cancellations.index', compact('cancellations'));
    }

    public function show(Cancellation $cancellation)
    {
        $cancellation->load(['booking.trip', 'requester', 'processor']);
        return view('pengelola.cancellations.show', compact('cancellation'));
    }

    public function update(Request $request, Cancellation $cancellation)
    {
        $request->validate([
            'action' => ['required', 'in:setujui,tolak'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        $cancellation->update([
            'status'       => $request->action === 'setujui' ? Cancellation::DISETUJUI : Cancellation::DITOLAK,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'note'         => $request->note,
        ]);

        return redirect()->route('pengelola.cancellations.index')
            ->with('success', 'Pembatalan berhasil diproses.');
    }
}
