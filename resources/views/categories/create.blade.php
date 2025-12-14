@extends('layouts.app')

@section('content')
<h4>Buat kategori makanan</h4>
<div class="container mt-5 mb-5">
    <form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="form-group mb-3">
        <label for="name">Kategori makanan</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" >
     <!-- tampilkan pesan error -->
     @error('name')
        <div class="alert alert-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="description">deskripsi makanan</label>
        <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <button type="submit" class="btn btn-md btn-primary me-3">Save</button>
     <button type="reset" class="btn btn-md btn-primary me-3">Reset</button>
</form>
</div>
@endsection