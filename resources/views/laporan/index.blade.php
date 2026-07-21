@extends('layouts.app', ['title' => 'Laporan'])

@section('content')
    <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:8px;">
        <h3 style="font-size:0.95rem;color:#1e293b;">
            <i class="fas fa-file-alt"></i> Laporan Aktivitas Kapal
        </h3>
    </div>
        <form action="{{ route('laporan.index') }}" method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;margin-bottom:1.5rem;padding:1rem;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;">
            <div class="form-group" style="margin-bottom:0;">
                <label for="dari" style="font-size:0.75rem;font-weight:600;display:block;margin-bottom:3px;color:#374151;"><i class="fas fa-calendar-day" style="color:#3b82f6;"></i> Dari Tanggal</label>
                <input type="date" id="dari" name="dari" class="form-control" value="{{ $dari }}" required style="padding:0.45rem 0.6rem;font-size:0.82rem;min-width:150px;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label for="sampai" style="font-size:0.75rem;font-weight:600;display:block;margin-bottom:3px;color:#374151;"><i class="fas fa-calendar-day" style="color:#3b82f6;"></i> Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" class="form-control" value="{{ $sampai }}" required style="padding:0.45rem 0.6rem;font-size:0.82rem;min-width:150px;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label for="status" style="font-size:0.75rem;font-weight:600;display:block;margin-bottom:3px;color:#374151;"><i class="fas fa-flag"></i> Status</label>
                <select id="status" name="status" class="form-control" style="padding:0.45rem 0.6rem;font-size:0.82rem;min-width:130px;">
                    <option value="">Semua Status</option>
                    <option value="IN" {{ $status == 'IN' ? 'selected' : '' }}>IN (Masuk)</option>
                    <option value="OUT" {{ $status == 'OUT' ? 'selected' : '' }}>OUT (Keluar)</option>
                    <option value="PASS" {{ $status == 'PASS' ? 'selected' : '' }}>PASS (Melintas)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:0;"><i class="fas fa-filter"></i> Tampilkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline" style="margin-bottom:0;"><i class="fas fa-rotate-right"></i> Reset</a>
        </form>

        @if(count($grouped) > 0)
            <div style="display:flex;gap:12px;margin-bottom:1.25rem;flex-wrap:wrap;">
                <div style="background:white;border:1px solid #e2e8f0;border-radius:10px;padding:0.75rem 1.25rem;display:flex;align-items:center;gap:12px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <div style="width:40px;height:40px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#3b82f6;"><i class="fas fa-ship"></i></div>
                    <div><div style="font-size:0.7rem;color:#64748b;text-transform:uppercase;letter-spacing:0.3px;">Total Aktivitas</div><div style="font-size:1.25rem;font-weight:700;color:#0f172a;">{{ $pergerakans->count() }}</div></div>
                </div>
                <div style="background:white;border:1px solid #bbf7d0;border-radius:10px;padding:0.75rem 1.25rem;display:flex;align-items:center;gap:12px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <div style="width:40px;height:40px;border-radius:8px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;color:#16a34a;"><i class="fas fa-circle-check"></i></div>
                    <div><div style="font-size:0.7rem;color:#64748b;text-transform:uppercase;letter-spacing:0.3px;">Masuk (IN)</div><div style="font-size:1.25rem;font-weight:700;color:#166534;">{{ $totalIn }}</div></div>
                </div>
                <div style="background:white;border:1px solid #fecaca;border-radius:10px;padding:0.75rem 1.25rem;display:flex;align-items:center;gap:12px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <div style="width:40px;height:40px;border-radius:8px;background:#fef2f2;display:flex;align-items:center;justify-content:center;color:#dc2626;"><i class="fas fa-arrow-right-from-bracket"></i></div>
                    <div><div style="font-size:0.7rem;color:#64748b;text-transform:uppercase;letter-spacing:0.3px;">Keluar (OUT)</div><div style="font-size:1.25rem;font-weight:700;color:#991b1b;">{{ $totalOut }}</div></div>
                </div>
                @if($totalPass > 0)
                <div style="background:white;border:1px solid #fde68a;border-radius:10px;padding:0.75rem 1.25rem;display:flex;align-items:center;gap:12px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <div style="width:40px;height:40px;border-radius:8px;background:#fffbeb;display:flex;align-items:center;justify-content:center;color:#d97706;"><i class="fas fa-arrow-right-arrow-left"></i></div>
                    <div><div style="font-size:0.7rem;color:#64748b;text-transform:uppercase;letter-spacing:0.3px;">Melintas (PASS)</div><div style="font-size:1.25rem;font-weight:700;color:#92400e;">{{ $totalPass }}</div></div>
                </div>
                @endif
            </div>

            @if(isset($chartData) && $chartData->count() > 1)
            <div style="background:white;border:1px solid #e2e8f0;border-radius:10px;padding:1rem;margin-bottom:1.25rem;">
                <h4 style="font-size:0.85rem;color:#1e293b;margin-bottom:0.75rem;"><i class="fas fa-chart-line" style="color:#3b82f6;"></i> Grafik Aktivitas</h4>
                <canvas id="chartLaporan" height="100"></canvas>
            </div>
            @endif

            <div style="font-size:0.82rem;color:#64748b;margin-bottom:0.75rem;">
                <i class="fas fa-calendar"></i> Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
                @if($status) | <i class="fas fa-flag"></i> Status: <strong>{{ $status }}</strong> @endif
                | <i class="fas fa-list"></i> {{ $pergerakans->count() }} Aktivitas
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-clock"></i> Waktu</th>
                            <th><i class="fas fa-ship"></i> Nama Kapal</th>
<th><i class="fas fa-radio"></i> Callsign</th>
<th>Jenis</th>
                            <th><i class="fas fa-flag"></i> Status</th>
                            <th><i class="fas fa-map-pin"></i> Pelabuhan Asal</th>
                            <th><i class="fas fa-location-dot"></i> Pelabuhan Tujuan</th>
                            <th><i class="fas fa-people-group"></i> Penumpang</th>
                            <th><i class="fas fa-truck"></i> Kendaraan</th>
                            <th><i class="fas fa-user-tie"></i> OPR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped as $g)
                            <tr>
                                <td style="vertical-align:top;">{{ $g['no'] }}</td>
                                <td style="white-space:nowrap;vertical-align:top;">{{ $g['waktu']->format('H:i') }}</td>
                                <td>
                                    <strong>{{ $g['nama_kapal'] }}</strong>
                                    @if($g['tk_nama'])
                                        <br><span style="color:#2563eb;font-size:0.82rem;">↳ <i class="fas fa-truck"></i> <strong>{{ $g['tk_nama'] }}</strong></span>
                                    @endif
                                </td>
                                <td>
                                    {{ $g['callsign'] }}
                                    @if($g['tk_callsign'] && $g['tk_callsign'] != '-')
                                        <br><span style="color:#2563eb;font-size:0.75rem;">{{ $g['tk_callsign'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-in">{{ $g['jenis_kapal'] }}</span>
                                    @if($g['tk_nama'])
                                        <br><span class="badge badge-pass" style="background:#dbeafe;color:#1e40af;margin-top:2px;">{{ $g['tk_jenis'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($g['status'] == 'IN')
                                        <span class="badge badge-in"><i class="fas fa-circle-check"></i> IN</span>
                                    @elseif($g['status'] == 'OUT')
                                        <span class="badge badge-out"><i class="fas fa-arrow-right-from-bracket"></i> OUT</span>
                                    @else
                                        <span class="badge badge-pass"><i class="fas fa-arrow-right-arrow-left"></i> PASS</span>
                                    @endif
                                </td>
                                <td>{{ $g['pelabuhan_asal'] ?? '-' }}</td>
                                <td>{{ $g['pelabuhan_tujuan'] ?? '-' }}</td>
                                <td style="font-size:0.78rem;">
                                    @if($g['jumlah_penumpang_dn'] || $g['jumlah_penumpang_ln'])
                                        <i class="fas fa-user" style="color:#3b82f6;"></i> DN: {{ $g['jumlah_penumpang_dn'] ?? 0 }}<br>
                                        <i class="fas fa-user" style="color:#8b5cf6;"></i> LN: {{ $g['jumlah_penumpang_ln'] ?? 0 }}
                                    @else
                                        <span style="color:#94a3b8;">-</span>
                                    @endif
                                </td>
                                <td style="font-size:0.78rem;">
                                    @php $hasKend = $g['kendaraan_r2'] || $g['kendaraan_r3'] || $g['kendaraan_r4'] || $g['kendaraan_r6'] || $g['kendaraan_bus']; @endphp
                                   @if($hasKend)
    R2:{{ $g['kendaraan_r2'] ?? 0 }}
    | R3:{{ $g['kendaraan_r3'] ?? 0 }}
    | R4:{{ $g['kendaraan_r4'] ?? 0 }}
    | R6:{{ $g['kendaraan_r6'] ?? 0 }}
    | Bus:{{ $g['kendaraan_bus'] ?? 0 }}
@else
                                        -
                                    @endif
                                </td>
                                <td><code>{{ $g['operator_vhf'] ?? '-' }}</code></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

           <div style="margin-top:1rem;display:flex;justify-content:flex-end;gap:10px;">

   

    <a href="{{ route('laporan.pdf', compact('dari', 'sampai', 'status')) }}" target="_blank" class="btn btn-primary">
        <i class="fas fa-file-pdf"></i> Cetak PDF
        <i class="fas fa-external-link-alt" style="font-size:0.7rem;margin-left:4px;"></i>
    </a>

</div>
        @else
            <div class="empty-state" style="padding:3rem 1rem;text-align:center;color:#94a3b8;">
                <div style="font-size:3rem;margin-bottom:0.75rem;"><i class="fas fa-file-alt" style="color:#94a3b8;"></i></div>
                <p>Tidak ada data Aktivitas dengan filter tersebut.</p>
                <a href="{{ route('pergerakan.create') }}" class="btn btn-primary mt-2"><i class="fas fa-circle-plus"></i> Input Pergerakan Baru</a>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
@if(isset($chartData) && $chartData->count() > 1)
<script>
    const labels = @json($chartData->map(fn($d) => \Carbon\Carbon::parse($d->tanggal)->isoFormat('D MMM')));
    const masuk = @json($chartData->map(fn($d) => (int)$d->masuk));
    const keluar = @json($chartData->map(fn($d) => (int)$d->keluar));
    new Chart(document.getElementById('chartLaporan'), {
    plugins: [ChartDataLabels],
        type: 'bar',
        data: {
            labels: labels,
           datasets: [
    {
        label: 'Masuk (IN)',
        data: masuk,
        backgroundColor: '#ff4800'
    },
    {
        label: 'Keluar (OUT)',
        data: keluar,
        backgroundColor: '#0d3b66'
    }
]
        },
        options: {
    responsive: true,

    datasets: {
        bar: {
            barPercentage: 0.8,
            categoryPercentage: 0.7
        }
    },

    plugins: {
    legend: {
        position: 'top',
        labels: {
            boxWidth: 12,
            padding: 12,
            font: { size: 11 }
        }
    },

    datalabels: {
        anchor: 'end',
        align: 'top',
        color: '#111827',

        font: {
            weight: 'bold',
            size: 12
        }
    }
},

    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 1,
                color: '#94a3b8'
            },
            grid: {
                color: 'rgba(0,0,0,0.04)'
            }
        },
        x: {
            ticks: {
                color: '#94a3b8',
                font: { size: 10 }
            },
            grid: {
                display: false
            }
        }
    }
}
    });
</script>
@endif
@endpush
