@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')
@section('page-sub', 'Manajemen hak akses admin dan petugas')

@section('content')
<div class="glass toolbar mb-3">
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center w-100">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-glass" placeholder="Cari nama atau email...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select form-glass">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') == 'admin')>Admin</option>
                <option value="petugas" @selected(request('role') == 'petugas')>Petugas</option>
            </select>
        </div>
        {{-- Tombol dilempar ke kanan --}}
        <div class="col d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-gold"><i class="bi bi-funnel"></i> Filter</button>
            <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#modalUser">
                <i class="bi bi-plus-lg"></i> Tambah Pengguna
            </button>
        </div>
    </form>
</div>

<div class="glass p-4">
    <div class="table-responsive">
        <table class="table table-glass align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>No. Telp</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar" style="width:32px; height:32px; font-size:.7rem;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <span class="fw-bold">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td>{{ $u->email }}</td>
                    <td><span class="role-badge">{{ ucfirst($u->role) }}</span></td>
                    <td>{{ $u->no_telp ?? '-' }}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-gold" 
                                onclick="editUser({{ json_encode($u) }})"
                                data-bs-toggle="modal" data-bs-target="#modalUser">
                            <i class="bi bi-pencil"></i>
                        </button>
                        @if($u->id != auth()->id())
                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pengguna ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>

{{-- Modal Tambah/Edit --}}
<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass" style="background: var(--sidebar-bg);">
            <form id="formUser" method="POST" action="{{ route('users.store') }}">
                @csrf
                <div id="methodField"></div>
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="userName" class="form-control form-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="userEmail" class="form-control form-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="userRole" class="form-select form-glass" required>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted" id="pwNote"></small></label>
                        <input type="password" name="password" id="userPassword" class="form-control form-glass">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telp</label>
                        <input type="text" name="no_telp" id="userTelp" class="form-control form-glass">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-gold w-100">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editUser(user) {
    const form = document.getElementById('formUser');
    form.action = `/settings/users/${user.id}`;
    document.getElementById('methodField').innerHTML = '@method("PUT")';
    document.getElementById('modalTitle').innerText = 'Edit Pengguna';
    document.getElementById('pwNote').innerText = '(Kosongkan jika tidak ingin ganti)';
    
    document.getElementById('userName').value = user.name;
    document.getElementById('userEmail').value = user.email;
    document.getElementById('userRole').value = user.role;
    document.getElementById('userTelp').value = user.no_telp;
    document.getElementById('userPassword').required = false;
}

// Reset modal saat dibuka untuk "Tambah"
document.getElementById('modalUser').addEventListener('hidden.bs.modal', function () {
    const form = document.getElementById('formUser');
    form.action = "{{ route('users.store') }}";
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').innerText = 'Tambah Pengguna';
    document.getElementById('pwNote').innerText = '';
    form.reset();
    document.getElementById('userPassword').required = true;
});
</script>
@endsection
