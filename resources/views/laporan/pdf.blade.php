<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pergerakan Kapal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', monospace; }
        body { padding: 12px; font-size: 7px; }
        .header { text-align: center; margin-bottom: 8px; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .header img { height: 35px; vertical-align: middle; }
        .header h2 { font-size: 11px; margin: 3px 0; }
        .header p { font-size: 8px; }
        .info { margin-bottom: 6px; font-size: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 6.5px; }
        table th { background: #e5e7eb; border: 0.5px solid #000; padding: 2px 1.5px; text-align: center; font-weight: bold; }
        table td { border: 0.5px solid #000; padding: 1.5px; vertical-align: top; }
        .text-center { text-align: center; }
        .tk-row td { background: #f0f7ff; }
        .tk-name { color: #2563eb; font-size: 6px; }
        .footer { margin-top: 8px; font-size: 7px; text-align: center; border-top: 1px solid #000; padding-top: 4px; }
        .signature {
    margin-top: 5px;
    width: 100%;
    font-size: 8px;
}

.signature-table {
    width: 100%;
    border: none;
}

.signature-table td {
    border: none;
    vertical-align: top;
}

.signature-left {
    width: 50%;
    text-align: left;
}

.signature-right {
    width: 50%;
    text-align: center;
}

.ttd-space {
    height: 50px;
}

.ttd-img {
    width: 30px;
    height: auto;
}
        .ship-name { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/Kala NAVIGASI.png') }}" style="height:35px;margin-right:8px;">
        <img src="{{ public_path('images/Logo Perhubungan.png') }}" style="height:35px;">
        <h2>REKAP LALU LINTAS KAPAL HARIAN</h2>
        <p>VTS Dumai | Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
    </div>

    <div class="info">
        <strong>Total:</strong> {{ count($grouped) }} |
        <strong>IN:</strong> {{ collect($grouped)->where('status', 'IN')->count() }} |
        <strong>OUT:</strong> {{ collect($grouped)->where('status', 'OUT')->count() }} |
        <strong>PASS:</strong> {{ collect($grouped)->where('status', 'PASS')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:14px;">No</th>
                <th style="width:28px;">Time</th>
                <th style="width:90px;">Ship Name</th>
                <th style="width:32px;">Callsign</th>
                <th style="width:20px;">MMSI</th>
                <th style="width:20px;">Type</th>
                <th style="width:16px;">Flag</th>
                <th style="width:28px;">GT</th>
               <th style="width:22px;">Length</th>
<th style="width:14px;">Width</th>
                <th style="width:38px;">Last Port</th>
                <th style="width:38px;">Next Port</th>
                <th style="width:30px;">ETA</th>
                <th style="width:22px;">Traffic</th>
                <th style="width:22px;">Pnp DN</th>
                <th style="width:22px;">Pnp LN</th>
                <th style="width:40px;">Kendaraan</th>
                <th style="width:20px;">Agen</th>
                <th style="width:22px;">Muatan</th>
                <th style="width:16px;">OPR</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $g)
                <tr>
                    <td class="text-center" rowspan="{{ $g['tk_nama'] ? 2 : 1 }}">{{ $g['no'] }}</td>
                    <td class="text-center" rowspan="{{ $g['tk_nama'] ? 2 : 1 }}">{{ $g['waktu']->format('H:i') }}</td>
                    <td class="ship-name">{{ $g['nama_kapal'] }}</td>
                    <td>{{ $g['callsign'] }}</td>
                    <td>{{ $g['mmsi'] }}</td>
                    <td class="text-center">{{ $g['jenis_kapal'] }}</td>
                    <td class="text-center">{{ $g['flag'] }}</td>
                    <td class="text-center">{{ $g['gt'] ? number_format($g['gt'], 0) : '-' }}</td>
                    <td class="text-center">{{ $g['panjang'] ? number_format($g['panjang'], 0) : '-' }}</td>
                    <td class="text-center">{{ $g['lebar'] ? number_format($g['lebar'], 0) : '-' }}</td>
                    <td>{{ $g['pelabuhan_asal'] ?? '-' }}</td>
                    <td>{{ $g['pelabuhan_tujuan'] ?? '-' }}</td>
                    <td class="text-center">{{ $g['eta'] ? \Carbon\Carbon::parse($g['eta'])->format('d/m H:i') : '-' }}</td>
                    <td class="text-center">{{ $g['status'] }}</td>
                    <td class="text-center">{{ $g['jumlah_penumpang_dn'] ?? '-' }}</td>
                    <td class="text-center">{{ $g['jumlah_penumpang_ln'] ?? '-' }}</td>
                    <td class="text-center">
                        @if($g['kendaraan_r2'] || $g['kendaraan_r3'] || $g['kendaraan_r4'] || $g['kendaraan_r6'] || $g['kendaraan_bus'])
                            R2:{{ $g['kendaraan_r2'] ?? 0 }} R3:{{ $g['kendaraan_r3'] ?? 0 }} R4:{{ $g['kendaraan_r4'] ?? 0 }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $g['agen'] }}</td>
                    <td>{{ $g['muatan'] ?? '-' }}</td>
                    <td class="text-center" rowspan="{{ $g['tk_nama'] ? 2 : 1 }}">{{ $g['operator_vhf'] ?? '-' }}</td>
                </tr>
                @if($g['tk_nama'])
                <tr class="tk-row">
                    <td class="tk-name">TONGKANG: {{ $g['tk_nama'] }}</td>
                    <td>{{ $g['tk_callsign'] }}</td>
                    <td>{{ $g['tk_mmsi'] }}</td>
                    <td class="text-center">{{ $g['tk_jenis'] }}</td>
                    <td class="text-center">{{ $g['tk_flag'] }}</td>
                    <td class="text-center">{{ $g['tk_gt'] ? number_format($g['tk_gt'], 0) : '-' }}</td>
                    <td class="text-center">{{ $g['tk_panjang'] ? number_format($g['tk_panjang'], 0) : '-' }}</td>
                    <td class="text-center">{{ $g['tk_lebar'] ? number_format($g['tk_lebar'], 0) : '-' }}</td>
                    <td colspan="3">{{ $g['pelabuhan_asal'] ?? '-' }} - {{ $g['pelabuhan_tujuan'] ?? '-' }}</td>
                    <td colspan="6"></td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>

   

<div class="signature">
    <p><strong>Dicetak Oleh,</strong></p>

    @if(Auth::user()->tanda_tangan && file_exists(storage_path('app/public/' . Auth::user()->tanda_tangan)))
        @php
            // Mengonversi file foto fisik menjadi format base64 secara langsung di memori server
            $imagePath = storage_path('app/public/' . Auth::user()->tanda_tangan);
            $imageData = base64_encode(file_get_contents($imagePath));
            $imageSrc = 'data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
        @endphp
        <img src="{{ $imageSrc }}" class="ttd-img" style="max-height: 60px; width: auto; display: block; margin: 4px 0;">
    @else
        <div class="ttd-space" style="height: 50px;"></div>
    @endif

    <p>________________________</p>
 <p>
 <strong>{{ strtoupper(Auth::user()->nama_lengkap) }}</strong><br>
        {{ ucfirst(Auth::user()->role) }} VTS Dumai
         <p>
        {{ now()->format('d F Y H:i') }} WIB
    </p>
    </p>
<p
</div>
</body>
</html>
