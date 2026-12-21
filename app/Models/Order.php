<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'menu_order';

    protected $fillable = [
        'order_code',
        'items',
        'total',
        'status',
        'payment_method',
        'order_date',
        'user_id',
        'no_hp',
        'pengiriman',
        'alamat',
        'bank_tujuan',
        'bukti_pembayaran',
        'cancel_reason',
    ];

    // Relasi 'belongsTo': Setiap pesanan (order) dimiliki oleh satu pengguna (user).
    // Menghubungkan tabel menu_order dengan tabel users menggunakan user_id.
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi 'hasMany': Satu pesanan dapat memiliki banyak detail pesanan (item menu yang dibeli).
    // Menghubungkan pesanan dengan tabel order_details.
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    // Relasi 'hasOne': Satu pesanan hanya dapat memiliki maksimal satu ulasan (review) dari pelanggan.
    public function review()
    {
        return $this->hasOne(Review::class, 'order_id');
    }
}
