@extends('layouts.app')

@section('title', 'Persetujuan Pendaftaran')

@section('content')
<div class="page-head">
    <div class="page-head-left">
        <span class="page-eyebrow"><i class="fas fa-user-check"></i> Pendaftaran</span>
        <h1 class="page-title">Persetujuan Akun Siswa</h1>
        <p class="page-desc">Tinjau data siswa yang mendaftar sebelum memberikan akses ke portal.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <strong>Menunggu persetujuan</strong>
        <span class="badge bg-warning text-dark ms-2">{{ $pendingUsers->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Email</th>
                    <th>Tanggal daftar</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->nis }}</td>
                        <td>{{ $user->kelas }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <form method="POST" action="{{ route('admin.registrations.approve', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check me-1"></i> Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.registrations.reject', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-times me-1"></i> Tidak disetujui
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada pendaftaran yang menunggu persetujuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
