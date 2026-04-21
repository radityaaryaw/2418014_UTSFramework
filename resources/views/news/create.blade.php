@extends('layouts.admin.master')

@section('title', 'Tambah Berita')
@section('page-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">
@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Tambah Berita</h1>
    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

    <div class="mb-3">
        <label for="title" class="form-label">Judul Berita</label>
        <input type="text"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            id="title"
            value="{{ old('title') }}">

        @error('title')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Kategori</label>

        <select name="category_id"
                id="category_id"
                class="form-control @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        @error('category_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Konten Berita</label>
        <textarea id="summernote" name="content" class="form-control">{{old('content')}}</textarea>
    </div>

    <input type="hidden" name="image" id="image" value="{{ old('image') }}">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('news.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
@endsection
@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
    // Gunakan noconflict safe approach
    (function($) {
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 300,
                placeholder: 'Tulis konten berita di sini...',
                // Jika masih tidak muncul, coba hapus dulu bagian callbacks untuk testing
                callbacks: {
                    onImageUpload: function(files) {
                        uploadImage(files[0]);
                    }
                }
            });
        });

        function uploadImage(file) {
            let formData = new FormData();
            formData.append("image", file);

            $.ajax({
                url: "{{ route('news.uploadImage') }}",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.url) {
                        $('#summernote').summernote('insertImage', response.url);
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }
    })(jQuery);
</script>
@endsection
