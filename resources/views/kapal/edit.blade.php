@extends('layouts.app', ['title' => 'Edit Kapal'])

@section('content')
    <div class="card" style="max-width:720px;">
        <h3 style="font-size:0.95rem;color:#1e293b;margin-bottom:1.25rem;"><i class="fas fa-pen-to-square"></i> Edit Data Kapal</h3>

        <form action="{{ route('kapal.update', $kapal) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label for="nama_kapal">Nama Kapal <span style="color:#dc2626;">*</span></label>
                <input type="text" id="nama_kapal" name="nama_kapal" class="form-control" value="{{ old('nama_kapal', $kapal->nama_kapal) }}" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="jenis_kapal">Jenis Kapal <span style="color:#dc2626;">*</span></label>
                    <select id="jenis_kapal" name="jenis_kapal" class="form-control" required>
                        <option value="">— Pilih Jenis —</option>
                        @foreach(['PSGR','TKR','CRG','TUG','RORO'] as $j)
                            <option value="{{ $j }}" {{ (old('jenis_kapal', $kapal->jenis_kapal) == $j) ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="flag">Flag (Bendera)</label>
                    <input type="text" id="flag" name="flag" class="form-control" value="{{ old('flag', $kapal->flag) }}" placeholder="IDN, SG, HKG, dll">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="callsign">Callsign</label>
                    <input type="text" id="callsign" name="callsign" class="form-control" value="{{ old('callsign', $kapal->callsign) }}">
                </div>
                <div class="form-group">
                    <label for="mmsi">MMSI</label>
                    <input type="text" id="mmsi" name="mmsi" class="form-control" value="{{ old('mmsi', $kapal->mmsi) }}">
                </div>
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label for="gt">GT</label>
                    <input type="number" id="gt" name="gt" class="form-control" value="{{ old('gt', $kapal->gt) }}" step="0.01">
                </div>
                <div class="form-group">
                    <label for="panjang">Panjang (m)</label>
                    <input type="number" id="panjang" name="panjang" class="form-control" value="{{ old('panjang', $kapal->panjang) }}" step="0.01">
                </div>
                <div class="form-group">
                    <label for="lebar">Lebar (m)</label>
                    <input type="number" id="lebar" name="lebar" class="form-control" value="{{ old('lebar', $kapal->lebar) }}" step="0.01">
                </div>
            </div>

            <div class="form-group">
                <label for="agen">Agen</label>
                <input type="text" id="agen" name="agen" class="form-control" value="{{ old('agen', $kapal->agen) }}">
            </div>

            <div style="display:flex;gap:8px;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success"><i class="fas fa-floppy-disk"></i> Update</button>
                <a href="{{ route('kapal.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
