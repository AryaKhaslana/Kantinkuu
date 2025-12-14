@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-white rounded-4 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-danger">Rek, Ayo beli di kantinku !</h1>
    <p class="fs-5 text-muted">Pilih makanan favoritmu, pesan online, tinggal ambil tanpa antri.</p>
    
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <form action="{{ route('welcome') }}" method="GET">
                <div class="input-group input-group-lg">
                    <input type="text" name="search" class="form-control border-primary" placeholder="Cari Nasi Goreng, Es Teh..." value="{{ request('search') }}">
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($menus as $menu)
    <div class="col">
        <div class="card h-100 border-0 shadow-sm hover-shadow rounded-4 overflow-hidden">
            <div class="position-relative">
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                        No Image
                    </div>
                @endif
                <span class="position-absolute top-0 end-0 bg-white text-primary badge m-2 shadow-sm rounded-pill px-3 py-2 border">
                    Rp {{ number_format($menu->price) }}
                </span>
            </div>

            <div class="card-body">
                <h5 class="card-title fw-bold text-dark">{{ $menu->name }}</h5>
                <p class="card-text text-muted small">{{ Str::limit($menu->description, 50) }}</p>
                
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="badge bg-light text-dark border">Stok: {{ $menu->stock }}</span>
                    <span class="text-primary fw-bold">{{ $menu->category->name }}</span>
                </div>
            </div>

            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <a href="{{ route('menus.showuser', $menu->id) }}" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                    Pesan Sekarang 🛒
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="fs-1">😢</div>
        <h4 class="text-muted mt-3">Yah, menu yang kamu cari nggak ada!</h4>
        <a href="{{ url('/') }}" class="btn btn-outline-primary mt-2">Lihat Semua Menu</a>
    </div>
    @endforelse
</div>
@endsection