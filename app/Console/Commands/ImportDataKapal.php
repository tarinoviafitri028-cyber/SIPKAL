<?php

namespace App\Console\Commands;

use App\Models\Kapal;
use App\Models\PergerakanKapal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ImportDataKapal extends Command
{
    protected $signature = 'sipkal:import {file?}';
    protected $description = 'Import data kapal & pergerakan dari file txt hasil ekstrak PDF';

    private $kapalCache = [];

    public function handle()
    {
        $file = $this->argument('file') ?? storage_path('app/import/Data_Kapal_Lengkap_output.txt');

        if (!file_exists($file)) {
            $this->error("File not found: $file");
            return 1;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->info("Memproses " . count($lines) . " baris...");

        $currentDate = '2025-08-01';
        $totalPergerakan = 0;
        $lastNo = null;
        $pendingTk = null;

        $defaultUser = User::where('username', 'admin')->first();
        if (!$defaultUser) {
            $this->error("Tidak ada user admin. Jalankan seeder dulu.");
            return 1;
        }

        // Hapus data lama 01 Aug dulu
        $deleted = PergerakanKapal::whereDate('waktu_kejadian', $currentDate)->delete();
        $this->info("Data lama 01 Aug: $deleted pergerakan dihapus.");

        foreach ($lines as $lineNum => $line) {
            $line = trim($line);
            if (!$line || str_contains($line, 'SHIP NAME') || str_contains($line, 'REKAPITULASI')) continue;

            $parts = preg_split('/\t/', $line);
            $parts = array_map('trim', $parts);

            $first = $parts[0] ?? '';
            $second = $parts[1] ?? '';

            if (!is_numeric($first) || !preg_match('/^\d{2}\.\d{2}$/', $second)) continue;

            $no = (int)$first;
            $time = $second;
            $shipName = $parts[2] ?? '';
            if (!$shipName) continue;

            $callsign = $parts[3] ?? '';
            $mmsi = $parts[4] ?? '';
            $type = $parts[5] ?? '';
            $flag = $parts[6] ?? '';
            $lastPort = $parts[7] ?? '';
            $nextPort = $parts[8] ?? '';
            $etaStr = $parts[9] ?? '';
            $gt = $this->parseNum($parts[10] ?? '');
            $length = $this->parseNum($parts[11] ?? '');
            $width = $this->parseNum($parts[12] ?? '');
            $agent = $parts[13] ?? '';
            $pos = $parts[14] ?? '';
            $tDN = $this->parseNum($parts[18] ?? '');
            $nDN = $this->parseNum($parts[19] ?? '');
            $tLN = $this->parseNum($parts[20] ?? '');
            $nLN = $this->parseNum($parts[21] ?? '');
            $r2 = $this->parseNum($parts[22] ?? '');
            $r3 = $this->parseNum($parts[23] ?? '');
            $r4 = $this->parseNum($parts[24] ?? '');
            $r6 = $this->parseNum($parts[25] ?? '');
            $bus = $this->parseNum($parts[26] ?? '');
            $opr = $parts[27] ?? '';
            $ket = $parts[28] ?? '';

            $waktu = $this->buildDateTime($currentDate, $time);
            $eta = $etaStr ? $this->parseETA($etaStr, $currentDate) : null;

            // Deteksi TB+TK: jika no sama dengan sebelumnya, ini TK lanjutan
            if ($no === $lastNo && $pendingTk) {
                $tkKapal = $this->findOrCreateKapal($shipName, $callsign, $mmsi, $type ?: 'TKG', $flag, $gt, $length, $width, $agent);

                $muatan = 'Tongkang: ' . $shipName . ($gt ? ' (GT: ' . $gt . ')' : '');
                $pendingTk->update(['keterangan_muatan' => $muatan]);

                $this->info("  $no. $shipName ($type) - TONGKANG (digabung)");
                $pendingTk = null;
                continue;
            }

            $status = $this->determineStatus($lastPort, $nextPort);
            $kapal = $this->findOrCreateKapal($shipName, $callsign, $mmsi, $type, $flag, $gt, $length, $width, $agent);
            $ppdn = ($nDN ?: 0) + ($tDN ?: 0);
            $ppln = ($nLN ?: 0) + ($tLN ?: 0);

            $pergerakan = PergerakanKapal::create([
                'kapal_id' => $kapal->id,
                'user_id' => $defaultUser->id,
                'status_pergerakan' => $status,
                'waktu_kejadian' => $waktu,
                'pelabuhan_asal' => $lastPort ?: null,
                'pelabuhan_tujuan' => $nextPort ?: null,
                'operator_vhf' => $opr ?: null,
                'eta' => $eta,
                'jumlah_penumpang_dn' => $ppdn ?: null,
                'jumlah_penumpang_ln' => $ppln ?: null,
                'kendaraan_r2' => $r2,
                'kendaraan_r3' => $r3,
                'kendaraan_r4' => $r4,
                'kendaraan_r6' => $r6,
                'kendaraan_bus' => $bus,
            ]);

            $this->info("  $no. $shipName ($type) - $status");
            $totalPergerakan++;
            $lastNo = $no;
            $pendingTk = $pergerakan;
        }

        $this->info("Selesai! $totalPergerakan pergerakan dicatat.");
        return 0;
    }

    private function findOrCreateKapal($nama, $callsign, $mmsi, $jenis, $flag, $gt, $panjang, $lebar, $agen)
    {
        $key = $mmsi ?: $callsign ?: $nama;
        if (isset($this->kapalCache[$key])) return $this->kapalCache[$key];

        $kapal = null;
        if ($mmsi) $kapal = Kapal::where('mmsi', $mmsi)->first();
        if (!$kapal && $callsign) $kapal = Kapal::where('callsign', $callsign)->whereNotNull('callsign')->first();
        if (!$kapal) $kapal = Kapal::where('nama_kapal', $nama)->first();

        if (!$kapal) {
            $kapal = Kapal::create([
                'nama_kapal' => $nama,
                'jenis_kapal' => $jenis ?: 'OTHER',
                'callsign' => $callsign ?: null,
                'mmsi' => $mmsi ?: null,
                'flag' => $flag ?: null,
                'gt' => $gt,
                'panjang' => $panjang,
                'lebar' => $lebar,
                'agen' => $agen ?: null,
            ]);
            $this->info("      + Kapal baru: $nama ($jenis)");
        } elseif ($gt && !$kapal->gt) {
            $kapal->update([
                'gt' => $gt,
                'panjang' => $panjang ?: $kapal->panjang,
                'lebar' => $lebar ?: $kapal->lebar,
                'flag' => $flag ?: $kapal->flag,
                'agen' => $agen ?: $kapal->agen,
            ]);
        }

        $this->kapalCache[$key] = $kapal;
        return $kapal;
    }

    private function parseNum($val)
    {
        $val = trim($val);
        return $val !== '' && is_numeric($val) ? (float)$val : null;
    }

    private function determineStatus($lastPort, $nextPort)
    {
        $lp = strtoupper(trim($lastPort ?: ''));
        $np = strtoupper(trim($nextPort ?: ''));
        if ($np === 'DUMAI') return 'IN';
        if ($lp === 'DUMAI') return 'OUT';
        return 'PASS';
    }

    private function buildDateTime($date, $time)
    {
        $parts = explode('.', $time);
        $h = (int)$parts[0];
        $m = isset($parts[1]) ? (int)$parts[1] : 0;
        return Carbon::parse($date)->setTime($h, $m);
    }

    private function parseETA($str, $currentDate)
    {
        if (preg_match('/(\d{2})\/(\d{2})-(\d{2})\.(\d{2})/', $str, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $hour = str_pad($m[3], 2, '0', STR_PAD_LEFT);
            $min = $m[4];
            $year = Carbon::parse($currentDate)->format('Y');
            return Carbon::createFromFormat('Y-m-d H:i', "{$year}-{$month}-{$day} {$hour}:{$min}");
        }
        return null;
    }
}
