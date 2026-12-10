<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Trip;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;

        $bookingsCount = Booking::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        $revenue = Payment::where('status', Payment::DITERIMA)
            ->whereYear('verified_at', $year)
            ->whereMonth('verified_at', $month)
            ->sum('amount');

        $rentalsCount = Rental::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        $popularTrips = Trip::withCount(['bookings as confirmed_bookings_count' => function ($q) use ($year, $month) {
                $q->where('status', Booking::TERKONFIRMASI)
                  ->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
            }])
            ->orderByDesc('confirmed_bookings_count')
            ->limit(5)
            ->get();

        return view('pengelola.reports.index', compact(
            'bookingsCount', 'revenue', 'rentalsCount', 'popularTrips', 'year', 'month'
        ));
    }
}
