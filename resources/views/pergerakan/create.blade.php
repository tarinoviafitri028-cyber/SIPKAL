@extends('layouts.app', ['title' => 'Input Pergerakan'])

@section('content')
    <div class="card" style="max-width:820px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
            <h3 style="font-size:0.95rem;color:#1e293b;"><i class="fas fa-ship"></i> Input Aktivitas Kapal</h3>
            <a href="{{ route('pergerakan.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-clock-rotate-left"></i> Riwayat</a>
        </div>

        <form action="{{ route('pergerakan.store') }}" method="POST" x-data="pergerakanForm()">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label for="kapal_id">Pilih Kapal Utama <span style="color:#dc2626;">*</span></label>
                    <select id="kapal_id" name="kapal_id" class="form-control" required x-model="kapalId" @change="onKapalChange()">
                        <option value="">— Pilih Kapal —</option>
                        @foreach($kapals as $kapal)
                            <option value="{{ $kapal->id }}"
        data-jenis="{{ $kapal->jenis_kapal }}"
        {{ old('kapal_id') == $kapal->id ? 'selected' : '' }}>

    {{ $kapal->nama_kapal }}
    | MMSI: {{ $kapal->mmsi ?? '-' }}
    | Call Sign: {{ $kapal->callsign ?? '-' }}

</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" x-show="isTUG()" x-cloak>
                    <label for="tk_kapal_id"><i class="fas fa-truck" style="color:#2563eb;"></i> Kapal Pendamping (Tongkang)</label>
                    <select id="tk_kapal_id" name="tk_kapal_id" class="form-control" x-model="tkKapalId">
                        <option value="">— Tanpa Tongkang —</option>
                        @foreach($tkKapals as $tk)
                            <option value="{{ $tk->id }}" {{ old('tk_kapal_id') == $tk->id ? 'selected' : '' }}>
                                {{ $tk->nama_kapal }} ({{ $tk->callsign ?? '-' }}) @if($tk->gt) | GT: {{ number_format($tk->gt, 0) }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="status_pergerakan">Status aktivitas <span style="color:#dc2626;">*</span></label>
                    <select id="status_pergerakan" name="status_pergerakan" class="form-control" required>
                        <option value="">— Pilih Status —</option>
                        <option value="IN" {{ old('status_pergerakan') == 'IN' ? 'selected' : '' }}>IN — Masuk</option>
                        <option value="OUT" {{ old('status_pergerakan') == 'OUT' ? 'selected' : '' }}>OUT — Keluar</option>
                        <option value="PASS" {{ old('status_pergerakan') == 'PASS' ? 'selected' : '' }}>PASS — Melintas</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="waktu_kejadian">Waktu Kejadian <span style="color:#dc2626;">*</span></label>
                    <input type="datetime-local" id="waktu_kejadian" name="waktu_kejadian" class="form-control" value="{{ old('waktu_kejadian', now()->format('Y-m-d\TH:i')) }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="pelabuhan_asal">Pelabuhan Asal</label>
                    <input type="text" id="pelabuhan_asal" name="pelabuhan_asal" class="form-control" value="{{ old('pelabuhan_asal') }}" placeholder="Contoh: DUMAI, BATAM, RUPAT">
                </div>
                <div class="form-group">
                    <label for="pelabuhan_tujuan">Pelabuhan Tujuan</label>
                    <input type="text" id="pelabuhan_tujuan" name="pelabuhan_tujuan" class="form-control" value="{{ old('pelabuhan_tujuan') }}" placeholder="Contoh: DUMAI, BATAM, SINGAPORE">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="eta">ETA (Estimasi Tiba)</label>
                    <input type="datetime-local" id="eta" name="eta" class="form-control" value="{{ old('eta') }}">
                </div>
                <div class="form-group">
                    <label for="operator_vhf">Operator VHF</label>
                    <input type="text" id="operator_vhf" name="operator_vhf" class="form-control" value="{{ old('operator_vhf') }}" placeholder="Inisial, contoh: DJP" maxlength="10">
                </div>
            </div>

            {{-- Muatan --}}
            <div class="form-group">
                <label for="muatan"><i class="fas fa-box"></i> Muatan / Keterangan</label>
                <input type="text" id="muatan" name="muatan" class="form-control" value="{{ old('muatan') }}" placeholder="Contoh: BBM, Pasir, CPO, Semen, dll" maxlength="200">
            </div>

            {{-- PSGR/RORO Fields --}}
            <div x-show="isPSGR()" x-cloak
                style="border:1px solid #bbf7d0;border-radius:8px;padding:1rem;margin-bottom:1rem;background:#f0fdf4;">
                <h4 style="font-size:0.85rem;color:#166534;margin-bottom:0.75rem;"><i class="fas fa-people-group"></i> Data Penumpang & Kendaraan (PSGR/RORO)</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="jumlah_penumpang_dn">Penumpang DN (Dalam Negeri)</label>
                        <input type="number" id="jumlah_penumpang_dn" name="jumlah_penumpang_dn" class="form-control" value="{{ old('jumlah_penumpang_dn') }}" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="jumlah_penumpang_ln">Penumpang LN (Luar Negeri)</label>
                        <input type="number" id="jumlah_penumpang_ln" name="jumlah_penumpang_ln" class="form-control" value="{{ old('jumlah_penumpang_ln') }}" min="0" placeholder="0">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label for="kendaraan_r2">R2</label>
                        <input type="number" id="kendaraan_r2" name="kendaraan_r2" class="form-control" value="{{ old('kendaraan_r2') }}" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="kendaraan_r3">R3</label>
                        <input type="number" id="kendaraan_r3" name="kendaraan_r3" class="form-control" value="{{ old('kendaraan_r3') }}" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="kendaraan_r4">R4</label>
                        <input type="number" id="kendaraan_r4" name="kendaraan_r4" class="form-control" value="{{ old('kendaraan_r4') }}" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="kendaraan_r6">R6</label>
                        <input type="number" id="kendaraan_r6" name="kendaraan_r6" class="form-control" value="{{ old('kendaraan_r6') }}" min="0" placeholder="0">
                    </div>
                </div>
                <div class="form-group" style="max-width:200px;">
                    <label for="kendaraan_bus">Bus</label>
                    <input type="number" id="kendaraan_bus" name="kendaraan_bus" class="form-control" value="{{ old('kendaraan_bus') }}" min="0" placeholder="0">
                </div>
            </div>

            {{-- TKR/CRG Fields --}}
            <div x-show="isMuatan()" x-cloak
                style="border:1px solid #fde68a;border-radius:8px;padding:1rem;margin-bottom:1rem;background:#fffbeb;">
                <h4 style="font-size:0.85rem;color:#92400e;margin-bottom:0.75rem;"><i class="fas fa-file-lines"></i> Keterangan Muatan (TKR/CRG)</h4>
                <div class="form-group">
                    <textarea id="keterangan_muatan" name="keterangan_muatan" class="form-control" rows="2" placeholder="Detail muatan, jumlah tonase, dll">{{ old('keterangan_muatan') }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success"><i class="fas fa-floppy-disk"></i> Simpan Aktivitas</button>
                <a href="{{ route('pergerakan.index') }}" class="btn btn-outline"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
    
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js" defer></script>
<style>[x-cloak] { display: none !important; }</style>
<script>
    function pergerakanForm() {
        return {
            kapalId: '{{ old("kapal_id") }}',
            kapalJenis: '',
            tkKapalId: '{{ old("tk_kapal_id") }}',
            init() {
                this.setJenis();
            },
            onKapalChange() {
                this.setJenis();
                if (!this.isTUG()) {
                    this.tkKapalId = '';
                }
            },
            setJenis() {
                const el = document.getElementById('kapal_id');
                const opt = el.options[el.selectedIndex];
                this.kapalJenis = opt ? (opt.dataset.jenis || '') : '';
            },
            isPSGR() {
                return this.kapalJenis === 'PSGR' || this.kapalJenis === 'RORO';
            },
            isMuatan() {
                return this.kapalJenis === 'TKR' || this.kapalJenis === 'CRG';
            },
            isTUG() {
                return this.kapalJenis === 'TUG';
            }
        }
    }
    

document.addEventListener("DOMContentLoaded", function() {
    new TomSelect("#kapal_id", {
        create: false,
        maxOptions: 10000,
        searchField: ["text"],
        placeholder: "Cari Nama Kapal / MMSI / Callsign..."
    });
});
</script>

@endpush
