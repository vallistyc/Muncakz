<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Cancellation;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Trip;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $pembayaranMenunggu = Payment::where('status', Payment::MENUNGGU)->count();
        $sewaDiajukan = Rental::where('status', Rental::DIAJUKAN)->count();
        $pembatalanDiajukan = Cancellation::where('status', Cancellation::DIAJUKAN)->count();
        $tripTerdekat = Trip::with('mountain')
            ->whereDate('departure_date', '>=', today())
            ->orderBy('departure_date')
            ->limit(5)
            ->get();

        return view('pengelola.dashboard', compact(
            'pembayaranMenunggu',
            'sewaDiajukan',
            'pembatalanDiajukan',
            'tripTerdekat'
        ));
    }
}
