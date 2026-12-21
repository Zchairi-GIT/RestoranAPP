<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'rating',
        'komentar',
    ];

    // Relasi 'belongsTo': Setiap ulasan ditulis oleh satu pengguna (pelanggan).
    // Menghubungkan tabel reviews dengan tabel users berdasarkan user_id.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi 'belongsTo': Setiap ulasan diberikan untuk satu pesanan spesifik.
    // Menghubungkan tabel reviews dengan tabel menu_order berdasarkan order_id.
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
