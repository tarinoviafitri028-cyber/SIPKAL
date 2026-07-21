@extends('layouts.app', ['title' => 'Edit User'])

@section('content')
    <div class="card" style="max-width:520px;">
        <h3 style="font-size:0.95rem;color:#1e293b;margin-bottom:1.25rem;"><i class="fas fa-pen-to-square"></i> Edit Pengguna</h3>

        <form action="{{ route('user.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="username">Username <span style="color:#dc2626;">*</span></label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
            </div>
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span style="color:#dc2626;">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password <span style="color:#94a3b8;font-weight:400;">(kosongkan jika tidak diubah)</span></label>
                <input type="password" id="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label for="role">Role <span style="color:#dc2626;">*</span></label>
                <select id="role" name="role" class="form-control" required>
                    <option value="operator" {{ (old('role', $user->role) == 'operator') ? 'selected' : '' }}>Operator</option>
                    <option value="admin" {{ (old('role', $user->role) == 'admin') ? 'selected' : '' }}>Admin</option>
                </select>
            </div>            <div class="form-group" style="margin-top: 1.25rem;">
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
                <button type="submit" class="btn btn-success"><i class="fas fa-floppy-disk"></i> Update</button>
                <a href="{{ route('user.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
