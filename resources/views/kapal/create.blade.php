@extends('layouts.app', ['title' => 'Tambah Kapal'])

@section('content')
    <div class="card" style="max-width:720px;">
        <h3 style="font-size:0.95rem;color:#1e293b;margin-bottom:1.25rem;"><i class="fas fa-ship"></i> Tambah Data Kapal Baru</h3>

        <form action="{{ route('kapal.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_kapal">Nama Kapal <span style="color:#dc2626;">*</span></label>
                <input type="text" id="nama_kapal" name="nama_kapal" class="form-control" value="{{ old('nama_kapal') }}" placeholder="Contoh: MV DUMAI LINE 11" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="jenis_kapal">Jenis Kapal <span style="color:#dc2626;">*</span></label>
                    <select id="jenis_kapal" name="jenis_kapal" class="form-control" required>
                        <option value="">— Pilih Jenis —</option>
                        <option value="PSGR" {{ old('jenis_kapal') == 'PSGR' ? 'selected' : '' }}>PSGR (Passenger)</option>
                        <option value="TKR" {{ old('jenis_kapal') == 'TKR' ? 'selected' : '' }}>TKR (Tanker)</option>
                        <option value="CRG" {{ old('jenis_kapal') == 'CRG' ? 'selected' : '' }}>CRG (Cargo)</option>
                        <option value="TUG" {{ old('jenis_kapal') == 'TUG' ? 'selected' : '' }}>TUG (Tugboat)</option>
                        <option value="RORO" {{ old('jenis_kapal') == 'RORO' ? 'selected' : '' }}>RORO</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="flag">Flag (Bendera)</label>
                    <input type="text" id="flag" name="flag" class="form-control" value="{{ old('flag') }}" placeholder="IDN, SG, HKG, dll">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="callsign">Callsign</label>
                    <input type="text" id="callsign" name="callsign" class="form-control" value="{{ old('callsign') }}" placeholder="Contoh: YCZZ2">
                </div>
                <div class="form-group">
                    <label for="mmsi">MMSI <span style="color:#94a3b8;font-weight:400;">(unik)</span></label>
                    <input type="text" id="mmsi" name="mmsi" class="form-control" value="{{ old('mmsi') }}" placeholder="Contoh: 525800104">
                </div>
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label for="gt">GT (Gross Tonnage)</label>
                    <input type="number" id="gt" name="gt" class="form-control" value="{{ old('gt') }}" step="0.01" placeholder="0">
                </div>
                <div class="form-group">
                    <label for="panjang">Panjang (m)</label>
                    <input type="number" id="panjang" name="panjang" class="form-control" value="{{ old('panjang') }}" step="0.01" placeholder="0">
                </div>
                <div class="form-group">
                    <label for="lebar">Lebar (m)</label>
                    <input type="number" id="lebar" name="lebar" class="form-control" value="{{ old('lebar') }}" step="0.01" placeholder="0">
                </div>
            </div>

            <div class="form-group">
                <label for="agen">Agen</label>
                <input type="text" id="agen" name="agen" class="form-control" value="{{ old('agen') }}" placeholder="Contoh: LIB, ASDP, PTK, SJA">
            </div>

            <div style="display:flex;gap:8px;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success"><i class="fas fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('kapal.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
