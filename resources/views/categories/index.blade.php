@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-primary">Kategori Makanan</h2>
                <p class="text-muted mb-0">Atur jenis-jenis makanan di sini.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                Tambah Kategori
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="px-4 py-3 border-0">Kategori Makanan</th>
                            <th class="py-3 border-0">Deskripsi</th>
                            <th class="py-3 text-end px-4 border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 fw-bold text-dark">{{ $category->name }}</td>
                            <td class="text-muted">{{ Str::limit($category->description, 60) }}</td>
                            <td class="text-end px-4">
                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm">
                                         Lihat
                                        </a>
                                    
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning text-white rounded-pill px-3 shadow-sm">
                                        Edit
                                    </a>
                                    
                                    <form onsubmit="return confirm('Yakin hapus kategori {{ $category->name }}?');" action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <h5>Data kategori masih kosong.</h5>
                                <p class="small">Silakan tambah kategori baru.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection