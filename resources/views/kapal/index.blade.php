@extends('layouts.app', ['title' => 'Data Kapal'])

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:8px;">
            <h3 style="font-size:0.95rem;color:#1e293b;"><i class="fas fa-ship"></i> Data Kapal Master</h3>
            <a href="{{ route('kapal.create') }}" class="btn btn-primary">+ Tambah Kapal</a>
        </div>

        <form action="{{ route('kapal.index') }}" method="GET" class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Cari nama kapal, callsign, atau MMSI..." value="{{ $search }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-magnifying-glass"></i> Cari</button>
            @if($search)
                <a href="{{ route('kapal.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kapal</th>
                        <th>Jenis</th>
                        <th>Callsign</th>
                        <th>MMSI</th>
                        <th>Flag</th>
                        <th>GT</th>
                        <th>Ukuran</th>
                        <th>Agen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kapals as $kapal)
                        <tr>
                            <td>{{ $loop->iteration + ($kapals->currentPage() - 1) * $kapals->perPage() }}</td>
                            <td><strong>{{ $kapal->nama_kapal }}</strong></td>
                            <td><span class="badge badge-in">{{ $kapal->jenis_kapal }}</span></td>
                            <td><code>{{ $kapal->callsign ?? '-' }}</code></td>
                            <td><code>{{ $kapal->mmsi ?? '-' }}</code></td>
                            <td>{{ $kapal->flag ?? '-' }}</td>
                            <td>{{ $kapal->gt ? number_format($kapal->gt, 0) : '-' }}</td>
                            <td>{{ $kapal->panjang ?? '-' }}×{{ $kapal->lebar ?? '-' }}m</td>
                            <td>{{ $kapal->agen ?? '-' }}</td>
                            <td>
                                <div class="inline-flex">
                                    <a href="{{ route('kapal.edit', $kapal) }}" class="btn btn-danger"><i class="fas fa-pen-to-square"></i></a>
                                    @if(Auth::user()->isAdmin())
                                        <form action="{{ route('kapal.destroy', $kapal) }}" method="POST" onsubmit="return confirm('Yakin hapus {{ $kapal->nama_kapal }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-can"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-ship" style="color:#94a3b8;"></i></div>
                                    <p>Belum ada data kapal.</p>
                                    <a href="{{ route('kapal.create') }}" class="btn btn-primary mt-2">Tambah Kapal Pertama</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $kapals->links() }}</div>
    </div>
@endsection
