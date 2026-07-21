<?php

namespace App\Http\Controllers;

use App\Models\PergerakanKapal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $query = PergerakanKapal::with('kapal', 'tkKapal')
            ->whereDate('waktu_kejadian', '>=', $dari)
            ->whereDate('waktu_kejadian', '<=', $sampai);

        if ($status) $query->where('status_pergerakan', $status);

        $pergerakans = $query->orderBy('waktu_kejadian')->get();
        $grouped = $this->buildRows($pergerakans);

        $totalIn = collect($grouped)->filter(fn($g) => $g['status'] === 'IN')->count();
        $totalOut = collect($grouped)->filter(fn($g) => $g['status'] === 'OUT')->count();
        $totalPass = collect($grouped)->filter(fn($g) => $g['status'] === 'PASS')->count();

        $chartData = PergerakanKapal::select(
            DB::raw('DATE(waktu_kejadian) as tanggal'),
            DB::raw("SUM(CASE WHEN status_pergerakan = 'IN' THEN 1 ELSE 0 END) as masuk"),
            DB::raw("SUM(CASE WHEN status_pergerakan = 'OUT' THEN 1 ELSE 0 END) as keluar")
        )
            ->whereDate('waktu_kejadian', '>=', $dari)
            ->whereDate('waktu_kejadian', '<=', $sampai)
            ->groupBy(DB::raw('DATE(waktu_kejadian)'))
            ->orderBy('tanggal')
            ->get();

        return view('laporan.index', compact(
            'grouped', 'pergerakans', 'dari', 'sampai', 'status',
            'totalIn', 'totalOut', 'totalPass', 'chartData'
        ));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'dari' => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
        ]);

        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $status = $request->input('status', '');

        $query = PergerakanKapal::with('kapal', 'tkKapal')
            ->whereDate('waktu_kejadian', '>=', $dari)
            ->whereDate('waktu_kejadian', '<=', $sampai);

        if ($status) $query->where('status_pergerakan', $status);

        $pergerakans = $query->orderBy('waktu_kejadian')->get();

        if ($pergerakans->isEmpty()) {
            return redirect()->route('laporan.index', compact('dari', 'sampai', 'status'))
                ->with('error', 'Tidak ada data pergerakan pada filter tersebut.');
        }

        $grouped = $this->buildRows($pergerakans);

        $pdf = Pdf::loadView('laporan.pdf', compact('grouped', 'pergerakans', 'dari', 'sampai'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-pergerakan-' . $dari . '-sampai-' . $sampai . '.pdf');
    }

public function exportExcel(Request $request)
{
    $request->validate([
        'dari' => 'required|date',
        'sampai' => 'required|date|after_or_equal:dari',
    ]);

    $dari = $request->input('dari');
    $sampai = $request->input('sampai');
    $status = $request->input('status', '');

    $query = PergerakanKapal::with('kapal', 'tkKapal')
        ->whereDate('waktu_kejadian', '>=', $dari)
        ->whereDate('waktu_kejadian', '<=', $sampai);

    if ($status) {
        $query->where('status_pergerakan', $status);
    }

    $pergerakans = $query->orderBy('waktu_kejadian')->get();

    if ($pergerakans->isEmpty()) {
        return redirect()->route('laporan.index', compact('dari', 'sampai', 'status'))
            ->with('error', 'Tidak ada data pergerakan pada filter tersebut.');
    }

    dd('Function exportExcel berhasil dipanggil');
}

    private function buildRows($pergerakans)
    {
        $result = [];
        $no = 0;

        foreach ($pergerakans as $p) {
            $no++;

            $tkNama = null;
            $tkCallsign = null;
            $tkJenis = null;
            $tkFlag = null;
            $tkGt = null;
            $tkPanjang = null;
            $tkLebar = null;
            $tkMmsi = null;

            if ($p->tkKapal) {
                $tkNama = $p->tkKapal->nama_kapal;
                $tkCallsign = $p->tkKapal->callsign ?? '-';
                $tkMmsi = $p->tkKapal->mmsi ?? '-';
                $tkJenis = $p->tkKapal->jenis_kapal;
                $tkFlag = $p->tkKapal->flag ?? '-';
                $tkGt = $p->tkKapal->gt;
                $tkPanjang = $p->tkKapal->panjang;
                $tkLebar = $p->tkKapal->lebar;
            } elseif ($p->keterangan_muatan && preg_match('/^Tongkang:\s*(.+?)(?:\s*\(GT:\s*([\d.]+)\))?$/', $p->keterangan_muatan, $m)) {
                $tkNama = trim($m[1]);
                $tkCallsign = '-';
                $tkMmsi = '-';
                $tkJenis = 'TKG';
                $tkFlag = $p->kapal->flag ?? '-';
                $tkGt = isset($m[2]) ? $m[2] : null;
                $tkPanjang = null;
                $tkLebar = null;
            }

            $result[] = [
                'no' => $no,
                'waktu' => $p->waktu_kejadian,
                'nama_kapal' => $p->kapal->nama_kapal,
                'callsign' => $p->kapal->callsign ?? '-',
                'mmsi' => $p->kapal->mmsi ?? '-',
                'jenis_kapal' => $p->kapal->jenis_kapal,
                'flag' => $p->kapal->flag ?? '-',
                'gt' => $p->kapal->gt,
                'panjang' => $p->kapal->panjang,
                'lebar' => $p->kapal->lebar,
                'agen' => $p->kapal->agen ?? '-',
                'status' => $p->status_pergerakan,
                'pelabuhan_asal' => $p->pelabuhan_asal,
                'pelabuhan_tujuan' => $p->pelabuhan_tujuan,
                'eta' => $p->eta,
                'operator_vhf' => $p->operator_vhf,
                'jumlah_penumpang_dn' => $p->jumlah_penumpang_dn,
                'jumlah_penumpang_ln' => $p->jumlah_penumpang_ln,
                'kendaraan_r2' => $p->kendaraan_r2,
                'kendaraan_r3' => $p->kendaraan_r3,
                'kendaraan_r4' => $p->kendaraan_r4,
                'kendaraan_r6' => $p->kendaraan_r6,
                'kendaraan_bus' => $p->kendaraan_bus,
                'muatan' => $p->muatan,
                'tk_nama' => $tkNama,
                'tk_callsign' => $tkCallsign,
                'tk_mmsi' => $tkMmsi,
                'tk_jenis' => $tkJenis,
                'tk_flag' => $tkFlag,
                'tk_gt' => $tkGt,
                'tk_panjang' => $tkPanjang,
                'tk_lebar' => $tkLebar,
            ];
        }

        return $result;
    }
}
