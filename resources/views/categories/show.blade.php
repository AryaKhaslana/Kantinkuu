@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-pill">
            &larr; Kembali ke Kategori
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="text-muted small text-uppercase fw-bold mb-3">Detail Kategori</h5>
                    
                    <h2 class="fw-bold text-primary mb-3">{{ $category->name }}</h2>
                    
                    <p class="text-muted mb-4">
                        {{ $category->description ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="d-flex justify-content-between text-muted small border-top pt-3">
                        <span>Dibuat: {{ $category->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning text-white rounded-pill">Edit Kategori</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Menu di Kategori "{{ $category->name }}"</h5>
                </div>
                <div class="card-body p-0">
                    @if($category->menus->count() > 0)
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Nama Menu</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="text-end px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->menus as $menu)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            @if($menu->image)
                                                <img src="{{ asset('storage/' . $menu->image) }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <span class="fw-bold">{{ $menu->name }}</span>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($menu->price) }}</td>
                                    <td>
                                        <span class="badge {{ $menu->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $menu->stock }}
                                        </span>
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-basket fs-1"></i>
                            <p>Belum ada menu di kategori ini.</p>
                            <a href="{{ route('menus.create') }}" class="btn btn-sm btn-primary rounded-pill">Tambah Menu</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection