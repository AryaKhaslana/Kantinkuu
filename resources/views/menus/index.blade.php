@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary">Daftar Menu Makanan</h2>
        <p class="text-muted mb-0">Kelola semua menu yang tersedia di kantin.</p>
    </div>
    <a href="{{ route('menus.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        Tambah Menu
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @foreach($menus as $menu)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm hover-shadow">
            
            <div class="position-relative">
                <a href="{{ route('menus.show', $menu->id) }}" class="text-decoration-none">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                            No Image
                        </div>
                    @endif
                </a>
                
                <span class="position-absolute top-0 start-0 bg-white text-dark badge m-2 shadow-sm rounded-pill px-3 py-2 border">
                    {{ $menu->category->name }}
                </span>
            </div>

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <a href="{{ route('menus.show', $menu->id) }}" class="text-decoration-none text-dark">
                        <h5 class="card-title fw-bold mb-0 hover-text-primary">{{ $menu->name }}</h5>
                    </a>
                </div>
                
                <h6 class="text-primary fw-bold mb-3">Rp {{ number_format($menu->price) }}</h6>
                
                <div class="d-flex justify-content-between text-muted small mb-3">
                    <span>Stok: <strong>{{ $menu->stock }}</strong></span>
                    <span>Update: {{ $menu->updated_at->diffForHumans() }}</span>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-outline-warning btn-sm rounded-pill">
                        Edit Menu
                    </a>
                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill" onclick="return confirm('Yakin mau hapus menu ini?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($menus->isEmpty())
    <div class="text-center py-5">
        <h4 class="text-muted">Belum ada menu nih 😅</h4>
        <p>Yuk tambah menu baru sekarang!</p>
    </div>
@endif
@endsection