@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="breadcrumb-custom" data-aos="fade-down">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h4 class="page-title">
                <i class="fas fa-user"></i>Detail Siswa
            </h4>
            <p class="page-subtitle">Informasi lengkap data siswa</p>
        </div>
        <div class="d-flex gap-2 mt-2 mt-sm-0">
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn-warning-gradient" style="text-decoration:none;padding:10px 20px;border-radius:10px;display:inline-flex;align-items:center;gap:8px;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('siswa.index') }}" class="btn-secondary-custom" style="text-decoration:none;padding:10px 20px;border-radius:10px;display:inline-flex;align-items:center;gap:8px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Card -->
    <div class="col-lg-4" data-aos="fade-right">
        <div class="card-premium text-center">
            <div class="card-body">
                @if($siswa->foto)
                    <img src="{{ asset($siswa->foto) }}" alt="Foto" 
                         class="rounded-circle mb-3" width="120" height="120" 
                         style="object-fit: cover; border: 4px solid #e9ecef;">
                @else
                    <div class="avatar-premium avatar-lg mx-auto mb-3">
                        {{ Str::substr($siswa->nama, 0, 1) }}
                    </div>
                @endif
                <h4 class="fw-bold mb-1">{{ $siswa->nama }}</h4>
                <p class="text-muted mb-3">
                    <i class="fas fa-id-card me-1"></i> {{ $siswa->nis }}
                </p>
                <span class="badge-premium {{ $siswa->status == 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}" style="font-size:0.9rem;">
                    <i class="fas fa-{{ $siswa->status == 'aktif' ? 'check-circle' : 'times-circle' }} me-1"></i>
                    {{ ucfirst($siswa->status) }}
                </span>
                
                <hr>
                
                <div class="row g-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Total Peminjaman</small>
                        <h5 class="fw-bold">{{ $siswa->peminjamen->count() }}</h5>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Bergabung</small>
                        <h5 class="fw-bold">{{ $siswa->created_at->format('d/m/Y') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="col-lg-8" data-aos="fade-left">
        <div class="card-premium">
            <div class="card-header">
                <span><i class="fas fa-info-circle"></i> Informasi Siswa</span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">NIS</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->nis }}</strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Nama</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->nama }}</strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Kelas</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->kelas }}</strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Jurusan</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->jurusan ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Jenis Kelamin</small>
                            </div>
                            <div>
                                <span class="badge-premium {{ $siswa->jenis_kelamin == 'L' ? 'badge-laki' : 'badge-perempuan' }}">
                                    {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Email</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->email ?? '-' }}</strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">No. Telepon</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->no_telepon ?? '-' }}</strong>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Tanggal Lahir</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d/m/Y') : '-' }}</strong>
                                @if($siswa->umur)
                                    <span class="text-muted">({{ $siswa->umur }} tahun)</span>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-start gap-3">
                            <div style="min-width:120px;">
                                <small class="text-muted">Alamat</small>
                            </div>
                            <div>
                                <strong>{{ $siswa->alamat ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card-premium mt-4" data-aos="fade-up">
    <div class="card-header">
        <span><i class="fas fa-history"></i> Riwayat Peminjaman</span>
        <span class="badge bg-primary rounded-pill">{{ $siswa->peminjamen->count() }} Transaksi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-premium mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa->peminjamen as $peminjaman)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $peminjaman->book->judul }}</strong>
                            <br>
                            <small class="text-muted">{{ $peminjaman->book->penulis }}</small>
                        </td>
                        <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</td>
                        <td>
                            @if($peminjaman->approval_status === 'pending')
                                <span class="badge-premium badge-dipinjam">
                                    <i class="fas fa-hourglass-half me-1"></i>Menunggu Persetujuan
                                </span>
                            @elseif($peminjaman->approval_status === 'rejected')
                                <span class="badge-premium badge-nonaktif">
                                    <i class="fas fa-times-circle me-1"></i>Tidak Disetujui
                                </span>
                            @else
                                <span class="badge-premium {{ $peminjaman->status == 'dipinjam' ? 'badge-dipinjam' : 'badge-tersedia' }}">
                                    <i class="fas fa-{{ $peminjaman->status == 'dipinjam' ? 'clock' : 'check-circle' }} me-1"></i>
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            @endif
                            @if($peminjaman->isOverdue())
                                <span class="badge-premium badge-nonaktif ms-1">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Terlambat
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-book-open text-muted fa-2x mb-2 d-block"></i>
                            <p class="text-muted">Belum ada riwayat peminjaman</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection