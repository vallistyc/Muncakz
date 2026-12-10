<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = isset($filters['from'])
            ? Carbon::parse($filters['from'])->startOfDay()
            : now()->startOfYear();
        $to = isset($filters['to'])
            ? Carbon::parse($filters['to'])->endOfDay()
            : now()->endOfDay();

        $pendapatan = DB::table('payments as p')
            ->join('bookings as b', 'b.id', '=', 'p.booking_id')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join('mountains as m', 'm.id', '=', 't.mountain_id')
            ->where('p.status', 'diterima')
            ->whereBetween('p.verified_at', [$from, $to])
            ->groupBy('m.id', 'm.name')
            ->select('m.name as gunung')
            ->selectRaw('COUNT(DISTINCT b.id) AS jumlah_booking')
            ->selectRaw('SUM(p.amount) AS total_pendapatan')
            ->orderByDesc('total_pendapatan')
            ->get();

        $okupansi = DB::table('trips as t')
            ->join('mountains as m', 'm.id', '=', 't.mountain_id')
            ->leftJoin('bookings as b', function ($join): void {
                $join->on('b.trip_id', '=', 't.id')
                    ->where('b.status', '=', 'terkonfirmasi');
            })
            ->whereBetween('t.departure_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('t.id', 't.title', 't.departure_date', 't.quota', 'm.name')
            ->select('t.title', 't.departure_date', 't.quota', 'm.name as gunung')
            ->selectRaw('COALESCE(SUM(b.participants_count), 0) AS peserta_terkonfirmasi')
            ->selectRaw('ROUND(COALESCE(SUM(b.participants_count), 0) * 100.0 / t.quota, 1) AS persen_terisi')
            ->orderBy('t.departure_date')
            ->get();

        $alat = DB::table('rental_items as ri')
            ->join('rentals as r', 'r.id', '=', 'ri.rental_id')
            ->join('gears as g', 'g.id', '=', 'ri.gear_id')
            ->whereIn('r.status', ['disetujui', 'dikembalikan'])
            ->whereBetween('r.start_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('g.id', 'g.name')
            ->select('g.name')
            ->selectRaw('SUM(ri.qty) AS total_unit')
            ->selectRaw('SUM(ri.subtotal) AS total_pendapatan')
            ->orderByDesc('total_unit')
            ->limit(10)
            ->get();

        return view('pengelola.reports.index', compact('pendapatan', 'okupansi', 'alat', 'from', 'to'));
    }
}
