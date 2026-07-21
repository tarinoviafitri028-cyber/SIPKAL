@extends('layouts.app', ['title' => 'Detail Pergerakan'])

@section('content')
    <div class="card" style="max-width:800px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 style="font-size:0.95rem;color:#1e293b;"><i class="fas fa-file-lines"></i> Detail Pergerakan Kapal</h3>
            <a href="{{ route('pergerakan.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <table>
            <tr><th style="width:180px;">Waktu Kejadian</th><td>{{ $pergerakan->waktu_kejadian->format('d/m/Y H:i') }}</td></tr>
            <tr><th>Nama Kapal</th><td>
                <strong>{{ $pergerakan->kapal->nama_kapal }}</strong>
                @if($pergerakan->tkKapal)
                    <br><span style="color:#2563eb;">↳ <i class="fas fa-truck"></i> Tongkang: <strong>{{ $pergerakan->tkKapal->nama_kapal }}</strong> ({{ $pergerakan->tkKapal->jenis_kapal }})</span>
                @endif
            </td></tr>
            <tr><th>Jenis Kapal</th><td>{{ $pergerakan->kapal->jenis_kapal }}</td></tr>
            <tr><th>Callsign / MMSI</th><td>{{ $pergerakan->kapal->callsign ?? '-' }} / {{ $pergerakan->kapal->mmsi ?? '-' }}</td></tr>
            <tr><th>Status</th><td>
                @if($pergerakan->status_pergerakan == 'IN')
                    <span class="badge badge-in">IN (Masuk)</span>
                @elseif($pergerakan->status_pergerakan == 'OUT')
                    <span class="badge badge-out">OUT (Keluar)</span>
                @else
                    <span class="badge badge-pass">PASS (Melintas)</span>
                @endif
            </td></tr>
            <tr><th>Pelabuhan Asal</th><td>{{ $pergerakan->pelabuhan_asal ?? '-' }}</td></tr>
            <tr><th>Pelabuhan Tujuan</th><td>{{ $pergerakan->pelabuhan_tujuan ?? '-' }}</td></tr>
            <tr><th>ETA</th><td>{{ $pergerakan->eta ? \Carbon\Carbon::parse($pergerakan->eta)->format('d/m/Y H:i') : '-' }}</td></tr>
            <tr><th>Operator VHF</th><td>{{ $pergerakan->operator_vhf ?? '-' }}</td></tr>
            <tr><th>Penumpang DN</th><td>{{ $pergerakan->jumlah_penumpang_dn ?? '-' }}</td></tr>
            <tr><th>Penumpang LN</th><td>{{ $pergerakan->jumlah_penumpang_ln ?? '-' }}</td></tr>
            <tr><th>Kendaraan R2/R3/R4/R6/Bus</th><td>{{ $pergerakan->kendaraan_r2 ?? '-' }} / {{ $pergerakan->kendaraan_r3 ?? '-' }} / {{ $pergerakan->kendaraan_r4 ?? '-' }} / {{ $pergerakan->kendaraan_r6 ?? '-' }} / {{ $pergerakan->kendaraan_bus ?? '-' }}</td></tr>
            <tr><th>Muatan</th><td>{{ $pergerakan->muatan ?? '-' }}</td></tr>
            <tr><th>Keterangan Muatan / Tongkang</th>
                <td>
                    @if($pergerakan->keterangan_muatan && str_starts_with($pergerakan->keterangan_muatan, 'Tongkang:'))
                        @php $tkNama = preg_replace('/^Tongkang:\s*(.+?)(?:\s*\(.*\))?$/', '$1', $pergerakan->keterangan_muatan); @endphp
                        <i class="fas fa-truck" style="color:#3b82f6;"></i> <strong>Tongkang:</strong> {{ $tkNama }}
                    @else
                        {{ $pergerakan->keterangan_muatan ?? '-' }}
                    @endif
                </td>
            </tr>
            <tr><th>Dicatat Oleh</th><td>{{ $pergerakan->user->nama_lengkap }} ({{ $pergerakan->user->role }})</td></tr>
        </table>

        @if($pergerakan->catatanPergerakans->count() > 0)
            <div style="margin-top:1.5rem;">
                <h4 style="font-size:0.85rem;color:#1e293b;margin-bottom:0.5rem;">Catatan Pergerakan</h4>
                @foreach($pergerakan->catatanPergerakans as $catatan)
                    <div style="background:#f8fafc;padding:0.75rem;border-radius:6px;margin-bottom:0.5rem;font-size:0.85rem;">
                        {{ $catatan->isi_catatan }}
                        <div style="color:#94a3b8;font-size:0.75rem;margin-top:4px;">{{ $catatan->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
