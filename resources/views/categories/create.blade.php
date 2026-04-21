@extends('layouts.admin.master')

@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Tambah Kategori</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Kategori</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   id="name"
                   value="{{ old('name') }}">

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

@endsection
