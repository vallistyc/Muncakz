<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Cancellation;
use App\Services\CancellationService;
use Illuminate\Http\Request;

class CancellationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Cancellation::DIAJUKAN);
        $cancellations = Cancellation::query()
            ->with(['booking.trip', 'requester'])
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->oldest()
            ->paginate(15)
            ->withQueryString();

        return view('pengelola.cancellations.index', compact('cancellations'));
    }

    public function show(Cancellation $cancellation)
    {
        $cancellation->load(['booking.trip', 'requester', 'processor']);

        return view('pengelola.cancellations.show', compact('cancellation'));
    }

    public function update(
        Request $request,
        Cancellation $cancellation,
        CancellationService $service
    ) {
        $data = $request->validate([
            'decision' => ['required', 'in:setuju,tolak'],
            'note' => ['nullable', 'required_if:decision,tolak', 'string', 'max:255'],
        ], [
            'note.required_if' => 'Catatan wajib diisi saat menolak pembatalan.',
        ]);

        if ($data['decision'] === 'setuju') {
            $service->approve($cancellation, $request->user());
        } else {
            $service->reject($cancellation, $request->user(), $data['note']);
        }

        return redirect()
            ->route('pengelola.cancellations.index')
            ->with('success', 'Pengajuan pembatalan berhasil diproses.');
    }
}
