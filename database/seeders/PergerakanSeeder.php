<?php

namespace Database\Seeders;

use App\Models\PergerakanKapal;
use App\Models\Kapal;
use App\Models\User;
use Illuminate\Database\Seeder;

class PergerakanSeeder extends Seeder
{
    public function run(): void
    {
        $userDJP = User::where('username', 'djp')->first()->id;
        $userRZ = User::where('username', 'rz')->first()->id;
        $userKH = User::where('username', 'kh')->first()->id;
        $userRF = User::where('username', 'rf')->first()->id;
        $userHDR = User::where('username', 'hdr')->first()->id;
        $userDG = User::where('username', 'dg')->first()->id;
        $userKK = User::where('username', 'kk')->first()->id;
        $userRizki = User::where('username', 'rizki')->first()->id;

        $getKapalId = function ($nama, $mmsi = null) {
            $query = Kapal::where('nama_kapal', $nama);
            if ($mmsi) {
                $query->where('mmsi', $mmsi);
            }
            return $query->first()?->id;
        };

        $pergerakans = [
            // ===== 29 AGUSTUS 2025 (FRIDAY) =====
            ['kapal' => 'MV DUMAI LINE 11', 'mmsi' => '525800104', 'status' => 'IN', 'waktu' => '2025-08-29 07:00:00', 'asal' => 'DUMAI', 'tujuan' => 'BATAM', 'eta' => '2025-08-29 14:20:00', 'gt' => 325, 'ppdn' => 44, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-29 07:20:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => null, 'gt' => 250, 'ppdn' => 65, 'ppln' => null, 'r2' => 28, 'r3' => 5, 'r4' => 8, 'r6' => null, 'bus' => 2, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-29 07:50:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => null, 'gt' => 419, 'ppdn' => 56, 'ppln' => null, 'r2' => 21, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 6, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MT LOMBA MAS', 'mmsi' => '525119052', 'status' => 'IN', 'waktu' => '2025-08-29 07:52:00', 'asal' => 'DUMAI', 'tujuan' => 'TELUK KABUNG', 'eta' => '2025-09-03 08:00:00', 'gt' => 23489, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MT BUANA KARYA I', 'mmsi' => '525901589', 'status' => 'IN', 'waktu' => '2025-08-29 07:55:00', 'asal' => 'PULAU SAMBU', 'tujuan' => 'DUMAI', 'eta' => '2025-08-29 17:40:00', 'gt' => 2998, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'SPOB TIRTA SAMUDERA XVIII', 'mmsi' => '525015670', 'status' => 'IN', 'waktu' => '2025-08-29 07:58:00', 'asal' => 'JAMBI', 'tujuan' => 'DUMAI', 'eta' => '2025-08-29 11:00:00', 'gt' => 1825, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-29 08:07:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-29 08:45:00', 'gt' => 213, 'ppdn' => 92, 'ppln' => null, 'r2' => 12, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MV INDOMAL REGAL', 'mmsi' => '525601509', 'status' => 'OUT', 'waktu' => '2025-08-29 08:37:00', 'asal' => 'DUMAI', 'tujuan' => 'MALAKA', 'eta' => '2025-08-02 12:00:00', 'gt' => 325, 'ppdn' => null, 'ppln' => 61, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KLM DUMAI SEJAHTERA', 'mmsi' => '525003539', 'status' => 'IN', 'waktu' => '2025-08-29 08:42:00', 'asal' => 'BATAM', 'tujuan' => 'DUMAI', 'eta' => '2025-08-29 11:00:00', 'gt' => 407, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-29 08:45:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => null, 'gt' => 250, 'ppdn' => 42, 'ppln' => null, 'r2' => 10, 'r3' => null, 'r4' => 10, 'r6' => null, 'bus' => 4, 'opr' => 'DJP', 'user' => $userDJP],

            // ... More entries from 29 Aug 2025

            // ===== 30 AGUSTUS 2025 (SATURDAY) =====
            ['kapal' => 'MV DUMAI LINE 11', 'mmsi' => '525800104', 'status' => 'OUT', 'waktu' => '2025-08-30 07:00:00', 'asal' => 'DUMAI', 'tujuan' => 'BATAM', 'eta' => '2025-08-30 14:20:00', 'gt' => 325, 'ppdn' => 44, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'TB GLOBAL MANDIRI', 'mmsi' => '525900772', 'status' => 'OUT', 'waktu' => '2025-08-30 07:02:00', 'asal' => 'DUMAI', 'tujuan' => 'KETAPANG', 'eta' => '2025-09-08 10:00:00', 'gt' => 112, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MV SAPPHIRE OF DUMAI', 'mmsi' => '525601701', 'status' => 'OUT', 'waktu' => '2025-08-30 07:04:00', 'asal' => 'DUMAI', 'tujuan' => 'BATAM', 'eta' => '2025-08-30 13:10:00', 'gt' => 277, 'ppdn' => 88, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MV BATAM JET 6', 'mmsi' => '525033368', 'status' => 'OUT', 'waktu' => '2025-08-30 07:07:00', 'asal' => 'DUMAI', 'tujuan' => 'BATAM', 'eta' => '2025-08-30 14:45:00', 'gt' => 127, 'ppdn' => 62, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-30 07:20:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 07:50:00', 'gt' => 250, 'ppdn' => 65, 'ppln' => null, 'r2' => 28, 'r3' => 5, 'r4' => 8, 'r6' => null, 'bus' => 2, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-30 07:50:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 08:25:00', 'gt' => 419, 'ppdn' => 56, 'ppln' => null, 'r2' => 21, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 6, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MT LOMBA MAS', 'mmsi' => '525119052', 'status' => 'OUT', 'waktu' => '2025-08-30 07:52:00', 'asal' => 'DUMAI', 'tujuan' => 'TELUK KABUNG', 'eta' => '2025-09-03 08:00:00', 'gt' => 23489, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MT BUANA KARYA I', 'mmsi' => '525901589', 'status' => 'IN', 'waktu' => '2025-08-30 07:55:00', 'asal' => 'PULAU SAMBU', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 17:40:00', 'gt' => 2998, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'SPOB TIRTA SAMUDERA XVIII', 'mmsi' => '525015670', 'status' => 'IN', 'waktu' => '2025-08-30 07:58:00', 'asal' => 'JAMBI', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 11:00:00', 'gt' => 1825, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-30 08:07:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 08:45:00', 'gt' => 213, 'ppdn' => 92, 'ppln' => null, 'r2' => 12, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MV INDOMAL REGAL', 'mmsi' => '525601509', 'status' => 'OUT', 'waktu' => '2025-08-30 08:37:00', 'asal' => 'DUMAI', 'tujuan' => 'MALAKA', 'eta' => null, 'gt' => 325, 'ppdn' => null, 'ppln' => 61, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KLM DUMAI SEJAHTERA', 'mmsi' => '525003539', 'status' => 'IN', 'waktu' => '2025-08-30 08:42:00', 'asal' => 'BATAM', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 11:00:00', 'gt' => 407, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-30 08:45:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 09:15:00', 'gt' => 250, 'ppdn' => 42, 'ppln' => null, 'r2' => 10, 'r3' => null, 'r4' => 10, 'r6' => null, 'bus' => 4, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'TB MEGAH 1609', 'mmsi' => '525976953', 'status' => 'OUT', 'waktu' => '2025-08-30 09:03:00', 'asal' => 'DUMAI', 'tujuan' => 'PORTKLANG', 'eta' => '2025-08-31 15:00:00', 'gt' => 190, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-30 09:10:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 09:40:00', 'gt' => 419, 'ppdn' => 67, 'ppln' => null, 'r2' => 10, 'r3' => null, 'r4' => 13, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'TB MILLENIUM', 'mmsi' => '525015124', 'status' => 'IN', 'waktu' => '2025-08-30 09:17:00', 'asal' => 'PEKANBARU', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 14:00:00', 'gt' => 223, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'IN', 'waktu' => '2025-08-30 09:27:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 10:10:00', 'gt' => 213, 'ppdn' => 36, 'ppln' => null, 'r2' => 13, 'r3' => null, 'r4' => 4, 'r6' => null, 'bus' => 9, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-30 10:12:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 10:45:00', 'gt' => 250, 'ppdn' => 58, 'ppln' => null, 'r2' => 17, 'r3' => null, 'r4' => 10, 'r6' => null, 'bus' => 5, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-30 10:40:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 11:10:00', 'gt' => 419, 'ppdn' => 43, 'ppln' => null, 'r2' => 13, 'r3' => null, 'r4' => 7, 'r6' => null, 'bus' => 4, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-30 10:46:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 11:30:00', 'gt' => 213, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'TB FPS 02', 'mmsi' => '525020256', 'status' => 'OUT', 'waktu' => '2025-08-30 10:49:00', 'asal' => 'DUMAI', 'tujuan' => 'TELUK MELANO', 'eta' => '2025-09-06 06:00:00', 'gt' => 96, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT EVA USUKI', 'mmsi' => '548651000', 'status' => 'OUT', 'waktu' => '2025-08-30 10:57:00', 'asal' => 'DUMAI', 'tujuan' => 'SINGAPORE', 'eta' => '2025-08-31 06:00:00', 'gt' => 11773, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MV INDOMAL EMPIRE', 'mmsi' => '525401100', 'status' => 'OUT', 'waktu' => '2025-08-30 11:15:00', 'asal' => 'DUMAI', 'tujuan' => 'PORTDIKSON', 'eta' => '2025-08-30 11:30:00', 'gt' => 272, 'ppdn' => null, 'ppln' => 227, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-30 11:22:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 12:00:00', 'gt' => 250, 'ppdn' => 24, 'ppln' => null, 'r2' => 717, 'r3' => null, 'r4' => 1, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT THERESA GALAXY', 'mmsi' => null, 'status' => 'OUT', 'waktu' => '2025-08-30 11:30:00', 'asal' => 'DUMAI', 'tujuan' => 'CINA', 'eta' => '2025-09-09 07:00:00', 'gt' => 12105, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MV INDOMAL SOVEREIGN', 'mmsi' => '525501051', 'status' => 'IN', 'waktu' => '2025-08-30 11:33:00', 'asal' => 'PORTDIKSON', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 12:00:00', 'gt' => 259, 'ppdn' => null, 'ppln' => 95, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-30 12:24:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 13:00:00', 'gt' => 419, 'ppdn' => 98, 'ppln' => null, 'r2' => 26, 'r3' => 1, 'r4' => 9, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'IN', 'waktu' => '2025-08-30 12:40:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 13:20:00', 'gt' => 213, 'ppdn' => 91, 'ppln' => null, 'r2' => 21, 'r3' => null, 'r4' => 10, 'r6' => null, 'bus' => 4, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MV EMERALD OF DUMAI', 'mmsi' => '525501982', 'status' => 'IN', 'waktu' => '2025-08-30 12:46:00', 'asal' => 'BATAM', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 13:05:00', 'gt' => null, 'ppdn' => 39, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-30 13:05:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 13:40:00', 'gt' => 250, 'ppdn' => 59, 'ppln' => null, 'r2' => 17, 'r3' => null, 'r4' => 10, 'r6' => null, 'bus' => 5, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KM MENANG JAYA', 'mmsi' => '525501932', 'status' => 'OUT', 'waktu' => '2025-08-30 13:26:00', 'asal' => 'DUMAI', 'tujuan' => 'LAMPUNG', 'eta' => '2025-08-30 08:00:00', 'gt' => 2867, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-30 13:40:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 14:20:00', 'gt' => 419, 'ppdn' => 57, 'ppln' => null, 'r2' => 16, 'r3' => null, 'r4' => 5, 'r6' => null, 'bus' => 5, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-30 14:10:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 14:50:00', 'gt' => 213, 'ppdn' => 80, 'ppln' => null, 'r2' => 14, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-30 14:40:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 15:10:00', 'gt' => 250, 'ppdn' => 54, 'ppln' => null, 'r2' => 9, 'r3' => null, 'r4' => 8, 'r6' => null, 'bus' => 4, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MV DUMAI LINE 9', 'mmsi' => '525300507', 'status' => 'IN', 'waktu' => '2025-08-30 14:41:00', 'asal' => 'BATAM', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 14:55:00', 'gt' => 325, 'ppdn' => 68, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'MV BATAM JET 2', 'mmsi' => '525021212', 'status' => 'IN', 'waktu' => '2025-08-30 14:49:00', 'asal' => 'BATAM', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 15:15:00', 'gt' => 185, 'ppdn' => 42, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT GAS LOMBOK', 'mmsi' => '525107022', 'status' => 'IN', 'waktu' => '2025-08-30 14:55:00', 'asal' => 'ARUN', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 15:30:00', 'gt' => null, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-30 15:03:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 15:30:00', 'gt' => 419, 'ppdn' => 71, 'ppln' => null, 'r2' => 21, 'r3' => 2, 'r4' => 12, 'r6' => null, 'bus' => 5, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MV INDOMAL REGAL', 'mmsi' => '525601509', 'status' => 'IN', 'waktu' => '2025-08-30 15:11:00', 'asal' => 'MALAKA', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 15:35:00', 'gt' => 325, 'ppdn' => null, 'ppln' => 135, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT ANGEL NO. 1', 'mmsi' => '477685900', 'status' => 'OUT', 'waktu' => '2025-08-30 15:29:00', 'asal' => 'DUMAI', 'tujuan' => 'PORTKLANG', 'eta' => '2025-08-31 08:00:00', 'gt' => 5019, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'IN', 'waktu' => '2025-08-30 15:38:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 16:15:00', 'gt' => 213, 'ppdn' => 60, 'ppln' => null, 'r2' => 20, 'r3' => 2, 'r4' => 6, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT S. SAHAMIT 3', 'mmsi' => '567002910', 'status' => 'OUT', 'waktu' => '2025-08-30 15:53:00', 'asal' => 'DUMAI', 'tujuan' => 'VIETNAM', 'eta' => '2025-09-03 06:00:00', 'gt' => 2023, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-30 15:59:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 16:30:00', 'gt' => 250, 'ppdn' => 68, 'ppln' => null, 'r2' => 18, 'r3' => null, 'r4' => 11, 'r6' => null, 'bus' => 4, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-30 16:33:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 17:05:00', 'gt' => 419, 'ppdn' => 72, 'ppln' => null, 'r2' => 14, 'r3' => 2, 'r4' => 17, 'r6' => null, 'bus' => 1, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-30 16:53:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 17:35:00', 'gt' => 213, 'ppdn' => 64, 'ppln' => null, 'r2' => 18, 'r3' => null, 'r4' => 12, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'MT AU TAURUS/P.08', 'mmsi' => '354087000', 'status' => 'OUT', 'waktu' => '2025-08-30 17:00:00', 'asal' => 'DUMAI', 'tujuan' => 'THAILAND', 'eta' => '2025-09-01 06:00:00', 'gt' => 11951, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-30 17:30:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 18:00:00', 'gt' => 250, 'ppdn' => 60, 'ppln' => null, 'r2' => 8, 'r3' => null, 'r4' => 12, 'r6' => null, 'bus' => 3, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-30 17:50:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 18:20:00', 'gt' => 419, 'ppdn' => 47, 'ppln' => null, 'r2' => 14, 'r3' => null, 'r4' => 5, 'r6' => null, 'bus' => 7, 'opr' => 'DJP', 'user' => $userDJP],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'IN', 'waktu' => '2025-08-30 18:11:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-30 18:50:00', 'gt' => 213, 'ppdn' => 79, 'ppln' => null, 'r2' => 21, 'r3' => 5, 'r4' => 9, 'r6' => null, 'bus' => 6, 'opr' => 'RZ', 'user' => $userRZ],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-30 18:39:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-30 19:20:00', 'gt' => 250, 'ppdn' => 38, 'ppln' => null, 'r2' => 11, 'r3' => null, 'r4' => 5, 'r6' => null, 'bus' => 5, 'opr' => 'DJP', 'user' => $userDJP],

            // ===== 31 AGUSTUS 2025 (SUNDAY) =====
            ['kapal' => 'MV EMERALD OF DUMAI', 'mmsi' => '525501982', 'status' => 'OUT', 'waktu' => '2025-08-31 07:05:00', 'asal' => 'DUMAI', 'tujuan' => 'BATAM', 'eta' => '2025-08-31 13:15:00', 'gt' => 277, 'ppdn' => 164, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'KH', 'user' => $userKH],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-31 07:30:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-31 08:00:00', 'gt' => 419, 'ppdn' => 110, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'KH', 'user' => $userKH],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-31 07:50:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-31 08:25:00', 'gt' => 250, 'ppdn' => 40, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'KH', 'user' => $userKH],
            ['kapal' => 'KMP SWARNA BENGAWAN', 'mmsi' => '525002112', 'status' => 'OUT', 'waktu' => '2025-08-31 08:05:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-31 08:40:00', 'gt' => 213, 'ppdn' => 60, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'KH', 'user' => $userKH],
            ['kapal' => 'MV INDOMAL KINGDOM', 'mmsi' => '525500415', 'status' => 'OUT', 'waktu' => '2025-08-31 08:25:00', 'asal' => 'DUMAI', 'tujuan' => 'MALAKA', 'eta' => '2025-08-31 15:00:00', 'gt' => null, 'ppdn' => null, 'ppln' => 86, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RF', 'user' => $userRF],
            ['kapal' => 'TB PATRA 1202', 'mmsi' => '525012112', 'status' => 'OUT', 'waktu' => '2025-08-31 08:31:00', 'asal' => 'DUMAI', 'tujuan' => 'MALAKA', 'eta' => '2025-08-31 08:00:00', 'gt' => 154, 'ppdn' => null, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RF', 'user' => $userRF],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'IN', 'waktu' => '2025-08-31 08:50:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-31 09:20:00', 'gt' => 419, 'ppdn' => 79, 'ppln' => null, 'r2' => null, 'r3' => null, 'r4' => null, 'r6' => null, 'bus' => null, 'opr' => 'RF', 'user' => $userRF],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'IN', 'waktu' => '2025-08-31 09:26:00', 'asal' => 'RUPAT', 'tujuan' => 'DUMAI', 'eta' => '2025-08-31 10:15:00', 'gt' => 250, 'ppdn' => 74, 'ppln' => null, 'r2' => 20, 'r3' => null, 'r4' => 6, 'r6' => null, 'bus' => null, 'opr' => 'RF', 'user' => $userRF],
            ['kapal' => 'KMP MURIA', 'mmsi' => '525119009', 'status' => 'OUT', 'waktu' => '2025-08-31 16:30:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-31 10:50:00', 'gt' => 419, 'ppdn' => 55, 'ppln' => null, 'r2' => 16, 'r3' => null, 'r4' => 6, 'r6' => null, 'bus' => null, 'opr' => 'RF', 'user' => $userRF],
            ['kapal' => 'KMP KAKAP', 'mmsi' => '525015477', 'status' => 'OUT', 'waktu' => '2025-08-31 16:54:00', 'asal' => 'DUMAI', 'tujuan' => 'RUPAT', 'eta' => '2025-08-31 11:25:00', 'gt' => 250, 'ppdn' => 69, 'ppln' => null, 'r2' => 11, 'r3' => null, 'r4' => 12, 'r6' => null, 'bus' => null, 'opr' => 'KH', 'user' => $userKH],
        ];

        foreach ($pergerakans as $data) {
            $kapal = $getKapalId($data['kapal'], $data['mmsi']);
            if (!$kapal) {
                continue;
            }

            PergerakanKapal::create([
                'kapal_id' => $kapal,
                'user_id' => $data['user'],
                'status_pergerakan' => $data['status'],
                'waktu_kejadian' => $data['waktu'],
                'pelabuhan_asal' => $data['asal'],
                'pelabuhan_tujuan' => $data['tujuan'],
                'operator_vhf' => $data['opr'],
                'eta' => $data['eta'],
                'jumlah_penumpang_dn' => $data['ppdn'],
                'jumlah_penumpang_ln' => $data['ppln'],
                'kendaraan_r2' => $data['r2'],
                'kendaraan_r3' => $data['r3'],
                'kendaraan_r4' => $data['r4'],
                'kendaraan_r6' => $data['r6'],
                'kendaraan_bus' => $data['bus'],
            ]);
        }
    }
}
