@extends('Layouts.admin.master')


@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Manajemen News</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">News</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Daftar News</h3>
                            <div class="card-tools">
                                <a href="{{ route('news.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah News
                                </a>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            @if (session('success'))
                                <div class="alert alert-success m-3">{{ session('success') }}</div>
                            @endif

                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px">No</th>
                                        <th>Nama News</th>
                                        <th style="width: 200px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($news as $index => $berita)
                                        <tr>
                                            <td>{{ $index + 1 }}.</td>
                                            <td><strong>{{ $berita->name }}</strong></td>
                                            <td>
                                                <a href="{{ route('news.edit', $berita->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>

                                                <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $berita->id }}">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>

                                                <form id="delete-form-{{ $category->id }}"
                                                    action="{{ route('news.destroy', $berita->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const deleteButtons = document.querySelectorAll(".delete-btn");

        deleteButtons.forEach(button => {
            button.addEventListener("click", function() {
                const categoryId = this.getAttribute("data-id");

                Swal.fire({
                    title: "Apakah Anda yakin?",
                    text: "Kategori yang dihapus tidak dapat dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${categoryId}`).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
