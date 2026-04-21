@extends('layouts.admin.master')

@section('title', 'Data Berita')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Data Berita</h1>
    <a href="{{ route('news.create') }}" class="btn btn-primary mb-3">Tambah Berita</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Cover</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($news as $index => $new)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $new->title }}</td>
                <td>{{ $new->category->name ?? '-' }}</td>
                <td>{{ Str::limit(strip_tags($new->content), 100) }}</td> <td>
                    @if($new->image)
                        <img src="{{ asset('storage/'.$new->image) }}" width="100">
                    @else
                        <span class="badge badge-secondary">No Image</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('news.edit', $new->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $new->id }}">Hapus</button>
                    <form id="delete-form-{{ $new->id }}" action="{{ route('news.destroy', $new->id) }}" method="POST" style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    <div class="py-5">
                        <i class="fas fa-folder-open fa-3x mb-3"></i>
                        <p>Belum ada data berita yang tersedia</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const deleteButtons = document.querySelectorAll(".delete-btn");

            deleteButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const newsId = this.getAttribute("data-id");

                    Swal.fire({
                        title: "Apakah Anda yakin?",
                        text: "Data berita yang dihapus tidak akan bisa dikembalikan!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus!",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Mengambil form berdasarkan ID unik dan mengirimnya
                            document.getElementById(`delete-form-${newsId}`).submit();
                        }
                    });
                });
            });
        });
    </script>

@endsection
