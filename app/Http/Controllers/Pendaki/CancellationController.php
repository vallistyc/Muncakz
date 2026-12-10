<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\CancellationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CancellationController extends Controller
{
    public function store(
        Request $request,
        Booking $booking,
        CancellationService $service
    ) {
        Gate::authorize('update', $booking);
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $service->submit($booking, $request->user(), $data['reason']);

        return redirect()
            ->route('pendaki.bookings.show', $booking)
            ->with('success', 'Pengajuan pembatalan terkirim dan menunggu persetujuan Pengelola.');
    }
}
