<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        
        // Pendapatan hari ini (hanya pesanan selesai)
        $pendapatanHariIni = Order::whereDate('order_date', $today)->whereIn('status', ['completed', 'diterima', 'selesai'])->sum('total');
        
        // Total pesanan
        $totalPesanan = Order::count();
        
        // Pesanan Terbaru (dengan search)
        $query = Order::latest();
        
        if ($search = $request->search) {
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('items', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }
        
        $orders = $query->take(10)->get();
        
        // Data untuk Grafik Pendapatan 7 Hari Terakhir
        $chartDates = [];
        $chartRevenues = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->translatedFormat('d M');
            $revenue = Order::whereDate('order_date', $date)->whereIn('status', ['completed', 'diterima', 'selesai'])->sum('total');
            $chartRevenues[] = $revenue;
        }
        
        // Rata-rata Ulasan & Distribusi
        $totalUlasan = \App\Models\Review::count();
        $ratingRataRata = \App\Models\Review::avg('rating') ?? 0;
        
        $ratingCounts = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingCounts[$i] = \App\Models\Review::where('rating', $i)->count();
        }
        
        return view('dashboard.index', compact(
            'pendapatanHariIni', 
            'totalPesanan', 
            'orders',
            'chartDates',
            'chartRevenues',
            'ratingRataRata',
            'totalUlasan',
            'ratingCounts'
        ));
    }
}
