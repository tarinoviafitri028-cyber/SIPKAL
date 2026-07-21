@extends('layouts.app', ['title' => 'Riwayat Pergerakan'])

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:8px;">
            <h3 style="font-size:0.95rem;color:#1e293b;"><i class="fas fa-clock-rotate-left"></i> Riwayat Aktivitas Kapal</h3>
            <a href="{{ route('pergerakan.create') }}" class="btn btn-primary"><i class="fas fa-circle-plus"></i> Input Baru</a>
        </div>

        <form action="{{ route('pergerakan.index') }}" method="GET" class="search-box" style="flex-wrap:wrap;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama kapal..." value="{{ $search }}" style="min-width:200px;">
            <input type="date" name="tanggal" class="form-control" style="max-width:180px;" value="{{ $tanggal }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            @if($search || $tanggal)
                <a href="{{ route('pergerakan.index') }}" class="btn btn-outline"><i class="fas fa-rotate-right"></i> Reset</a>
            @endif
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th><i class="fas fa-clock"></i> Waktu</th>
                        <th><i class="fas fa-ship"></i> Nama Kapal</th>
                        <th>Jenis</th>
                        <th><i class="fas fa-flag"></i> Status</th>
                        <th><i class="fas fa-map-pin"></i> Asal → Tujuan</th>
                        <th><i class="fas fa-people-group"></i> Penumpang</th>
                        <th><i class="fas fa-truck"></i> Kendaraan</th>
                        <th><i class="fas fa-user-tie"></i> OPR</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pergerakans as $p)
                        <tr>
                            <td>{{ $loop->iteration + ($pergerakans->currentPage() - 1) * $pergerakans->perPage() }}</td>
                            <td style="white-space:nowrap;">
                                <strong>{{ $p->waktu_kejadian->format('d/m/Y') }}</strong>
                                <br><span style="color:#94a3b8;font-size:0.78rem;">{{ $p->waktu_kejadian->format('H:i') }}</span>
                            </td>
                            <td>
                                <strong>{{ $p->kapal->nama_kapal }}</strong>
                                @if($p->tkKapal)
                                    <br><span style="color:#2563eb;font-size:0.82rem;">↳ <i class="fas fa-truck"></i> {{ $p->tkKapal->nama_kapal }}</span>
                                @elseif($p->keterangan_muatan && str_starts_with($p->keterangan_muatan, 'Tongkang:'))
                                    @php
                                        $tkNama = preg_replace('/^Tongkang:\s*(.+?)(?:\s*\(.*\))?$/', '$1', $p->keterangan_muatan);
                                    @endphp
                                    <br><span style="color:#3b82f6;font-size:0.82rem;">↳ <i class="fas fa-truck"></i> {{ $tkNama }}</span>
                                @endif
                                <br><span style="color:#94a3b8;font-size:0.75rem;">
                                    <i class="fas fa-microphone"></i> {{ $p->kapal->callsign ?? '-' }}
                                    <span style="margin:0 4px;">|</span>
                                    <i class="fas fa-qrcode"></i> {{ $p->kapal->mmsi ?? '-' }}
                                </span>
                            </td>
                            <td><span class="badge badge-in">{{ $p->kapal->jenis_kapal }}</span></td>
                            <td>
                                @if($p->status_pergerakan == 'IN')
                                    <span class="badge badge-in"><i class="fas fa-circle-check"></i> IN</span>
                                @elseif($p->status_pergerakan == 'OUT')
                                    <span class="badge badge-out"><i class="fas fa-arrow-right-from-bracket"></i> OUT</span>
                                @else
                                    <span class="badge badge-pass"><i class="fas fa-arrow-right-arrow-left"></i> PASS</span>
                                @endif
                            </td>
                            <td style="font-size:0.82rem;">
                                @if($p->pelabuhan_asal || $p->pelabuhan_tujuan)
                                    <i class="fas fa-arrow-right-to-city" style="color:#3b82f6;margin-right:3px;"></i> {{ $p->pelabuhan_asal ?? '-' }}
                                    <i class="fas fa-arrow-right" style="color:#94a3b8;margin:0 3px;font-size:0.7rem;"></i>
                                    <i class="fas fa-city" style="color:#16a34a;margin-right:3px;"></i> {{ $p->pelabuhan_tujuan ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td style="font-size:0.78rem;">
                                @if($p->jumlah_penumpang_dn || $p->jumlah_penumpang_ln)
                                    <i class="fas fa-user" style="color:#3b82f6;"></i> DN: {{ $p->jumlah_penumpang_dn ?? 0 }}
                                    <br>
                                    <i class="fas fa-user" style="color:#8b5cf6;"></i> LN: {{ $p->jumlah_penumpang_ln ?? 0 }}
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td style="font-size:0.78rem;">
                                @php
                                    $hasKend = $p->kendaraan_r2 || $p->kendaraan_r3 || $p->kendaraan_r4 || $p->kendaraan_r6 || $p->kendaraan_bus;
                                @endphp
                                @if($hasKend)
                                    <i class="fas fa-motorcycle" style="color:#f59e0b;"></i> {{ $p->kendaraan_r2 ?? 0 }}
                                    <i class="fas fa-car" style="color:#3b82f6;margin-left:4px;"></i> {{ $p->kendaraan_r4 ?? 0 }}
                                    @if($p->kendaraan_bus)
                                        <br><i class="fas fa-bus" style="color:#16a34a;"></i> {{ $p->kendaraan_bus }}
                                    @endif
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td><code>{{ $p->operator_vhf ?? '-' }}</code></td>
                            <td><a href="{{ route('pergerakan.show', $p) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <div style="font-size:3rem;margin-bottom:0.75rem;"><i class="fas fa-clock-rotate-left" style="color:#94a3b8;"></i></div>
                                    <p>Tidak ada data pergerakan.</p>
                                    @if($search || $tanggal)
                                        <p style="font-size:0.8rem;color:#94a3b8;">Coba ubah filter pencarian.</p>
                                    @else
                                        <a href="{{ route('pergerakan.create') }}" class="btn btn-primary mt-2">
                                            <i class="fas fa-circle-plus"></i> Input Pergerakan Pertama
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $pergerakans->links() }}</div>
    </div>
@endsection
