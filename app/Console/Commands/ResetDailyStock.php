<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ResetDailyStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'menu:reset-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset menu daily stock back to default_stock value';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai proses reset stok harian...');

        // Update semua stok menjadi default_stock
        $updated = \App\Models\Menu::query()->update([
            'stock' => \Illuminate\Support\Facades\DB::raw('default_stock')
        ]);

        $this->info("Berhasil mereset stok untuk {$updated} menu.");
    }
}
