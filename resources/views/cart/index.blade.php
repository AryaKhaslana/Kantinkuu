@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold">🛒 Keranjang Belanjaanmu</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($carts->isEmpty())
        <div class="alert alert-warning text-center p-5">
            <h4>Keranjang Masih Kosong Bro!</h4>
            <a href="{{ route('welcome') }}" class="btn btn-primary mt-3">Cari Makan Dulu bro</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($carts as $cart)
                        @php 
                            $subtotal = $cart->menu->price * $cart->quantity;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold">{{ $cart->menu->name }}</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($cart->menu->price) }}</td>
                            <td>{{ $cart->quantity }}</td>
                            <td class="fw-bold text-primary">Rp {{ number_format($subtotal) }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">Total Bayar:</td>
                            <td colspan="2" class="fw-bold fs-5 text-primary">Rp {{ number_format($total) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('welcome') }}" class="btn btn-outline-secondary me-2">Tambah Menu Lain</a>
                    
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-md px-5 fw-bold" onclick="return confirm('Yakin mau checkout?')">
                            Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection