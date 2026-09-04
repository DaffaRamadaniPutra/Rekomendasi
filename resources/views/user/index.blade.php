@extends('layouts.admin.app')

@section('title', 'Data User')

@section('content')

<div class="container-fluid">

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Data Pengguna (User)</h4>
            <p class="text-muted mb-0">Kelola akun pengguna dan hak akses sistem (Admin & User).</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('user.create') }}" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah User
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i>Daftar Pengguna</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="8%">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th width="15%">Role</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center">
                                    @if($user->role == 'admin')
                                        <span class="badge bg-danger px-3 py-2">Admin</span>
                                    @else
                                        <span class="badge bg-success px-3 py-2">User</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm px-3">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline form-delete" data-title="Hapus User?" data-confirm="Yakin ingin menghapus user {{ $user->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Data user belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection