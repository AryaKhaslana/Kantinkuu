@extends('layouts.app')

@section('content')
<div class="container py-4">
    
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('welcome') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $menu->name }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 overflow-hidden rounded-4">
                <div class="row g-0">
                    
                    <div class="col-md-5 bg-light position-relative">
                        @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 400px;">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted" style="min-height: 300px;">
                                <div class="text-center">
                                    <i class="bi bi-camera-fill fs-1"></i>
                                    <p class="mt-2">Gambar belum tersedia</p>
                                </div>
                            </div>
                        @endif
                        
                        <span class="position-absolute top-0 start-0 m-3 badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill border">
                            📂 {{ $menu->category->name }}
                        </span>
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">
                            
                            <div>
                                <h1 class="fw-bold mb-1">{{ $menu->name }}</h1>
                                <h2 class="text-primary fw-bold mb-3">Rp {{ number_format($menu->price) }}</h2>
                                
                                <div class="mb-4">
                                    @if($menu->stock > 0)
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill">
                                            <i class="bi bi-check-circle-fill me-1"></i> Tersedia: {{ $menu->stock }} Porsi
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill">
                                            <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                                        </span>
                                    @endif
                                </div>

                                <h6 class="fw-bold text-muted text-uppercase small">Deskripsi Menu</h6>
                                <p class="text-muted" style="line-height: 1.6;">
                                    {{ $menu->description ?? 'Tidak ada deskripsi tambahan.' }}
                                </p>
                            </div>

                            <hr class="my-4 opacity-10">
                            
                            <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                
                                @if($menu->stock > 0)
                                    <div class="mb-3">
                                        <label class="fw-bold form-label">Mau Pesan Berapa?</label>
                                        <div class="input-group" style="width: 150px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                                            <input type="number" name="quantity" class="form-control text-center fw-bold" value="1" min="1" max="{{ $menu->stock }}" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="fw-bold form-label">Catatan (Opsional)</label>
                                        <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Jangan pedes, kuah dipisah..."></textarea>
                                    </div>

                                    <div class="d-grid gap-2">
                                        @auth
                                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm fw-bold">
                                                <i class="bi bi-cart-plus me-2"></i> Masukkan Keranjang
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-warning btn-lg rounded-pill fw-bold">
                                                Login Dulu Buat Pesan
                                            </a>
                                        @endauth
                                    </div>
                                @else
                                    <div class="alert alert-danger text-center border-0 rounded-3">
                                        <strong>Maaf, stok menu ini lagi kosong!</strong> 😢
                                    </div>
                                    <div class="d-grid">
                                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary rounded-pill">Cari Menu Lain</a>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection