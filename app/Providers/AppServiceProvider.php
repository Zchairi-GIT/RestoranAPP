<?php

namespace App\Providers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Jangan jalankan saat perintah Artisan / CLI agar migrate tidak error
        if ($this->app->runningInConsole()) {
            return;
        }

        // Pastikan tabel yang dibutuhkan sudah ada
        if (! Schema::hasTable('cache') || ! Schema::hasTable('menus')) {
            return;
        }

        // Fitur Reset Stok Otomatis Berdasarkan Jam Spesifik 
        // Set waktu target sesuai permintaan 
        $targetTime = '00:00';
        $today = now()->toDateString();

        // Mengecek apakah jam saat ini sudah melewati/sama dengan 00:00
        // DAN memastikan apakah reset untuk hari ini belum dilakukan (menggunakan Cache)
        if (now()->format('H:i') >= $targetTime && ! Cache::has('reset_stok_harian_' . $today)) {
            
            // Lakukan update stok secara langsung (Lebih aman dari Artisan::call di HTTP request)
            \App\Models\Menu::query()->update([
                'stock' => DB::raw('default_stock')
            ]);
            
            // Simpan penanda di Cache sampai penghujung hari ini agar tidak dijalankan berkali-kali
            Cache::put(
                'reset_stok_harian_' . $today, 
                true, 
                now()->endOfDay()
            );
        }
    }
}
