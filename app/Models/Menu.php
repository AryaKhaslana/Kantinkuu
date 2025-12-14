<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Menu BARU butuh harga, stok, gambar, dll
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id', // Relasi ke kategori
        'image',
    ];

    // Tambahin ini biar bisa panggil nama kategori di tabel menu
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}