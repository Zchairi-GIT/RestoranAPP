<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'name',
        'category',
        'price',
        'default_stock',
        'stock',
        'image',
    ];

    // Relasi 'hasMany': Satu menu bisa dipesan dalam banyak pesanan yang berbeda.
    // Relasi ini menghubungkan model Menu dengan model OrderDetail berdasarkan kolom menu_id.
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'menu_id');
    }
}
