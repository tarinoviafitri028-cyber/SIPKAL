<?php

namespace App\Http\Controllers;

use App\Models\Kapal;
use App\Models\PergerakanKapal;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $totalKapal = Kapal::count();
        $totalPergerakan = PergerakanKapal::count();
        $totalMasuk = PergerakanKapal::where('status_pergerakan', 'IN')->count();
        $totalKeluar = PergerakanKapal::where('status_pergerakan', 'OUT')->count();

        $jenisStat = Kapal::select('jenis_kapal', DB::raw('count(*) as total'))
            ->groupBy('jenis_kapal')
            ->orderBy('total', 'desc')
            ->get();

        $hariIni = PergerakanKapal::whereDate('waktu_kejadian', now()->startOfDay())->count();
        $bulanIni = PergerakanKapal::whereMonth('waktu_kejadian', now()->month)
            ->whereYear('waktu_kejadian', now()->year)
            ->count();

        return view('landing', compact(
            'totalKapal', 'totalPergerakan', 'totalMasuk', 'totalKeluar',
            'jenisStat', 'hariIni', 'bulanIni'
        ));
    }
}
