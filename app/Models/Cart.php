<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id',  // Siapa yang beli
        'menu_id',  // Apa yang dibeli
        'quantity', // Berapa banyak
    ];

    // Relasi ke User (Keranjang ini milik siapa?)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Menu (Isi keranjangnya makanan apa?)
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}