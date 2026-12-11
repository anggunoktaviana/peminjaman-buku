@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="breadcrumb-custom" data-aos="fade-down">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h4 class="page-title">
                <i class="fas fa-book-edit"></i>Edit Buku
            </h4>
            <p class="page-subtitle">Perbarui informasi buku</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn-secondary-custom mt-2 mt-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card-premium" data-aos="fade-up">
    <div class="card-header">
        <span><i class="fas fa-book-edit"></i> Form Edit Buku</span>
        <span class="text-muted" style="font-weight:400;font-size:0.85rem;">
            <i class="fas fa-asterisk text-danger"></i> Wajib diisi
        </span>
    </div>
    <div class="card-body">
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="judul" class="form-label-premium">
                            Judul Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-premium @error('judul') is-invalid @enderror" 
                               id="judul" name="judul" value="{{ old('judul', $book->judul) }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="penulis" class="form-label-premium">
                            Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-premium @error('penulis') is-invalid @enderror" 
                               id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" required>
                        @error('penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isbn" class="form-label-premium">
                            ISBN <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-premium @error('isbn') is-invalid @enderror" 
                               id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="stok" class="form-label-premium">
                            Stok <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control form-premium @error('stok') is-invalid @enderror" 
                               id="stok" name="stok" value="{{ old('stok', $book->stok) }}" min="1" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label-premium">Foto Sampul Buku</label>
                        <div class="foto-upload-wrapper">
                            @if($book->foto)
                                <div class="foto-preview mb-2">
                                    <img src="{{ asset($book->foto) }}" alt="Foto Buku" 
                                         style="max-width:150px;max-height:150px;border-radius:12px;border:2px solid #e9ecef;">
                                    <p class="text-muted small mt-1">Foto saat ini</p>
                                </div>
                            @endif
                            <div class="foto-preview mb-2" id="fotoPreview" style="display:none;">
                                <img id="previewImage" src="#" alt="Preview" 
                                     style="max-width:150px;max-height:150px;border-radius:12px;border:2px solid #e9ecef;">
                            </div>
                            <input type="file" class="form-control form-premium @error('foto') is-invalid @enderror" 
                                   id="foto" name="foto" accept="image/*" onchange="previewFoto(this)">
                            <small class="text-muted">Format: JPG, PNG, WebP (max 2MB)</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-gradient">
                    <i class="fas fa-save me-2"></i>Update
                </button>
                <a href="{{ route('books.index') }}" class="btn-secondary-custom">
                    <i class="fas fa-times me-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    const previewImage = document.getElementById('previewImage');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection