@extends('layouts.app', ['title' => 'Tambah User'])

@section('content')
    <div class="card" style="max-width:520px;">
        <h3 style="font-size:0.95rem;color:#1e293b;margin-bottom:1.25rem;">
            <i class="fas fa-user-plus"></i> Tambah Pengguna Baru
        </h3>

        <!-- PENTING: Wajib menambahkan enctype="multipart/form-data" untuk unggah berkas -->
        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="username">Username <span style="color:#dc2626;">*</span></label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" placeholder="username" required>
            </div>
            
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span style="color:#dc2626;">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" placeholder="Nama operator" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password <span style="color:#dc2626;">*</span></label>
                <input type="password" id="password" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
            </div>
            
            <div class="form-group">
                <label for="role">Role <span style="color:#dc2626;">*</span></label>
                <select id="role" name="role" class="form-control" required>
                    <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}><i class="fas fa-hard-hat"></i> Operator</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}><i class="fas fa-shield-halved"></i> Admin</option>
                </select>
            </div>
            
            <!-- INPUT UNTUK UNGGAH FOTO TANDA TANGAN -->
            <div class="form-group" style="margin-top: 1.25rem;">
                <label for="tanda_tangan">Upload Foto Tanda Tangan</label>
                <input type="file" id="tanda_tangan" name="tanda_tangan" class="form-control" accept="image/png, image/jpeg, image/jpg" style="padding: 4px;">
                <small style="color: #64748b; display: block; margin-top: 4px;">Format yang diperbolehkan: PNG, JPG, JPEG. Maksimal 2MB.</small>
                
                <!-- Area Pratinjau Gambar -->
                <div id="preview-container" style="display: none; margin-top: 10px; border: 1px dashed #cbd5e1; padding: 8px; border-radius: 6px; text-align: center; background: #f8fafc;">
                    <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 5px;">Pratinjau Tanda Tangan:</p>
                    <img id="image-preview" src="#" alt="Pratinjau" style="max-height: 120px; max-width: 100%; border-radius: 4px;">
                </div>
            </div>

            <div style="display:flex;gap:8px;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success"><i class="fas fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('user.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>

    <!-- Script JavaScript untuk memproses pratinjau gambar secara lokal -->
    <script>
        document.getElementById('tanda_tangan').addEventListener('change', function(e) {
            const previewContainer = document.getElementById('preview-container');
            const imagePreview = document.getElementById('image-preview');
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(event) {
                    imagePreview.src = event.target.result;
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '#';
                previewContainer.style.display = 'none';
            }
        });
    </script>
@endsection