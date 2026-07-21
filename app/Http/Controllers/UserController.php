<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Pastikan menggunakan Facade Storage

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('nama_lengkap')->paginate(20);

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(StoreUserRequest $request)
    {
        // Pastikan di StoreUserRequest, validasi 'tanda_tangan' adalah 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        // Memproses upload file foto jika diunggah oleh user
        if ($request->hasFile('tanda_tangan')) {
            $file = $request->file('tanda_tangan');
            
            // Menyimpan file ke folder storage/app/public/tanda_tangan
            // Fungsi store() otomatis menghasilkan nama acak yang aman dari duplikasi
            $path = $file->store('tanda_tangan', 'public');
            
            // Simpan path/jalur file tersebut ke dalam array data database
            $data['tanda_tangan'] = $path;
        }

        User::create($data);

        return redirect()->route('user.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        // Pastikan di UpdateUserRequest, validasi 'tanda_tangan' adalah 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        $data = $request->validated();

        if (isset($data['password']) && $data['password']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        // Proses update file foto jika ada file baru yang diunggah
        if ($request->hasFile('tanda_tangan')) {
            // Hapus berkas tanda tangan lama di server jika ada, agar tidak memenuhi kapasitas disk
            if ($user->tanda_tangan && Storage::disk('public')->exists($user->tanda_tangan)) {
                Storage::disk('public')->delete($user->tanda_tangan);
            }

            // Simpan berkas baru
            $file = $request->file('tanda_tangan');
            $path = $file->store('tanda_tangan', 'public');
            $data['tanda_tangan'] = $path;
        }

        $user->update($data);

        return redirect()->route('user.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->pergerakanKapals()->exists()) {
            return redirect()->route('user.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat pergerakan.');
        }

        // Hapus file tanda tangan dari penyimpanan server sebelum menghapus data user dari DB
        if ($user->tanda_tangan && Storage::disk('public')->exists($user->tanda_tangan)) {
            Storage::disk('public')->delete($user->tanda_tangan);
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}