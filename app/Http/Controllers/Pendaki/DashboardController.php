<?php

namespace App\Http\Controllers\Pendaki;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rental;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $bookingAktif = $user->bookings()
            ->where('status', '!=', Booking::DIBATALKAN)
            ->count();
        $tagihan = $user->bookings()
            ->with('trip')
            ->where('status', Booking::MENUNGGU_PEMBAYARAN)
            ->get();
        $sewaBerjalan = $user->rentals()
            ->where('status', Rental::DISETUJUI)
            ->count();

        return view('pendaki.dashboard', compact('bookingAktif', 'tagihan', 'sewaBerjalan'));
    }
}
