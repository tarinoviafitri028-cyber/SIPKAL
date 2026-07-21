@extends('layouts.app', ['title' => 'Manajemen User'])

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:8px;">
            <h3 style="font-size:0.95rem;color:#1e293b;"><i class="fas fa-users-gear"></i> Manajemen Pengguna</h3>
            <a href="{{ route('user.create') }}" class="btn btn-primary">+ Tambah User</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                            <td><code>{{ $user->username }}</code></td>
                            <td><strong>{{ $user->nama_lengkap }}</strong></td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge badge-admin">Admin</span>
                                @else
                                    <span class="badge badge-operator">Operator</span>
                                @endif
                            </td>
                            <td style="color:#64748b;font-size:0.8rem;">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="inline-flex">
                                    <a href="{{ route('user.edit', $user) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen-to-square"></i></a>
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('user.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin hapus user {{ $user->nama_lengkap }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-can"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-users" style="color:#94a3b8;"></i></div>
                                    <p>Belum ada pengguna.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $users->links() }}</div>
    </div>
@endsection
