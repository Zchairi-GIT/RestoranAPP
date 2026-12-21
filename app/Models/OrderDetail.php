<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'jumlah',
        'harga'
    ];

    // Relasi 'belongsTo': Setiap detail pesanan merupakan bagian dari satu pesanan utama.
    // Menghubungkan tabel order_details dengan tabel menu_order berdasarkan order_id.
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    // Relasi 'belongsTo': Setiap detail pesanan merujuk pada satu menu spesifik.
    // Menghubungkan tabel order_details dengan tabel menu berdasarkan menu_id.
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
