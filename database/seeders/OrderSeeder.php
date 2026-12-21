<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::now()->format('Y-m-d');
        
        $orders = [
            [ 'order_code' => 'ORD-001', 'items' => '2x Ayam Goreng, 1x Es Teh', 'total' => 65000, 'status' => 'pending', 'order_date' => $today, 'payment_method' => 'QRIS', 'created_at' => Carbon::parse("$today 10:30:00") ],
            [ 'order_code' => 'ORD-002', 'items' => '1x Ayam Panggang, 1x Jus Jeruk', 'total' => 45000, 'status' => 'cooking', 'order_date' => $today, 'payment_method' => 'Tunai', 'created_at' => Carbon::parse("$today 10:45:00") ],
            [ 'order_code' => 'ORD-003', 'items' => '3x Nasi Goreng, 3x Es Jeruk, 2x Nasi Putih, 1x Kerupuk, 1x Sambal', 'total' => 90000, 'status' => 'ready', 'order_date' => $today, 'payment_method' => 'Transfer Bank', 'created_at' => Carbon::parse("$today 11:00:00") ],
            [ 'order_code' => 'ORD-004', 'items' => '1x Sate Ayam, 1x Nasi Putih', 'total' => 35000, 'status' => 'completed', 'order_date' => $today, 'payment_method' => 'QRIS', 'created_at' => Carbon::parse("$today 09:15:00") ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
