@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary rounded-pill">
            &larr; Kembali ke Daftar Menu
        </a>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center">
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 400px;">
                @else
                    <div class="text-muted text-center py-5">
                        <i class="bi bi-image fs-1"></i>
                        <p>Tidak ada gambar</p>
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">
                        {{ $menu->category->name ?? 'Tanpa Kategori' }}
                    </span>

                    <h1 class="fw-bold mb-2">{{ $menu->name }}</h1>
                    
                    <h3 class="text-primary fw-bold mb-4">
                        Rp {{ number_format($menu->price) }}
                    </h3>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-6">
                            <small class="text-muted d-block">Stok Tersedia</small>
                            <span class="fs-5 fw-bold {{ $menu->stock > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $menu->stock }} Porsi
                            </span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Terakhir Diupdate</small>
                            <span class="fw-medium">{{ $menu->updated_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>

                    @if(isset($menu->description))
                        <div class="mb-4">
                            <h6 class="fw-bold text-muted text-uppercase small">Deskripsi</h6>
                            <p class="text-secondary leading-relaxed">
                                {{ $menu->description }}
                            </p>
                        </div>
                    @endif

                    <div class="d-flex gap-2 mt-auto">
                        <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning text-white px-4 rounded-pill">
                            Edit Menu
                        </a>
                        
                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger px-4 rounded-pill" onclick="return confirm('Yakin hapus menu ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection