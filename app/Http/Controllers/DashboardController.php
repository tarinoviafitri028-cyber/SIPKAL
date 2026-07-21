<?php

namespace App\Http\Controllers;

use App\Models\Kapal;
use App\Models\PergerakanKapal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();

        $totalHariIni = PergerakanKapal::whereDate('waktu_kejadian', $today)->count();
        $masukHariIni = PergerakanKapal::whereDate('waktu_kejadian', $today)
            ->where('status_pergerakan', 'IN')->count();
        $keluarHariIni = PergerakanKapal::whereDate('waktu_kejadian', $today)
            ->where('status_pergerakan', 'OUT')->count();

        $chartData = PergerakanKapal::select(
            DB::raw('DATE(waktu_kejadian) as tanggal'),
            DB::raw("SUM(CASE WHEN status_pergerakan = 'IN' THEN 1 ELSE 0 END) as masuk"),
            DB::raw("SUM(CASE WHEN status_pergerakan = 'OUT' THEN 1 ELSE 0 END) as keluar")
        )
            ->whereDate('waktu_kejadian', '>=', now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(waktu_kejadian)'))
            ->orderBy('tanggal')
            ->get();

        $totalKapal = Kapal::count();

        return view('dashboard.index', compact(
            'totalHariIni',
            'masukHariIni',
            'keluarHariIni',
            'chartData',
            'totalKapal'
        ));
    }
}
