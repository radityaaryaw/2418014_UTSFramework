@extends('layouts.admin.master')

@section('title', 'Edit Berita')

@section('page-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Berita</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">DATA SAAT INI</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Judul Berita :</label>
                    <p class="form-control bg-light">{{ $news->title }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Deskripsi Berita :</label>
                    <p class="form-control bg-light">{{ strip_tags($news->content) }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Kategori Berita :</label>
                    <p class="form-control bg-light">{{ $news->category?->name ?? 'Tanpa Kategori' }}</p>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted">Cover Saat Ini :</label><br>
                @if($news->image)
                    <img src="{{ asset('storage/'.$news->image) }}" width="150" class="img-thumbnail">
                @else
                    <span class="text-danger small italic">Tidak ada gambar cover</span>
                @endif
            </div>
        </div>
    </div>

    <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Judul Baru</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $news->title) }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Kategori</label>
                    <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $news->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Konten Berita</label>
                    <textarea id="summernote" name="content">{{ old('content', $news->content) }}</textarea>
                    <small class="text-muted">Gambar pertama yang dimasukkan akan otomatis menjadi cover berita.</small>
                    @error('content') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-success px-4">Update Berita</button>
                    <a href="{{ route('news.index') }}" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 300,
            placeholder: 'Masukkan isi berita terbaru...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endsection
