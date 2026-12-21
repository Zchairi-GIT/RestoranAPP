<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu_order', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('user')->onDelete('cascade');
            $table->string('no_hp')->nullable();
            $table->string('pengiriman')->nullable();
            $table->text('alamat')->nullable();
            $table->string('bank_tujuan')->nullable();
            $table->string('bukti_pembayaran')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_order', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'no_hp', 'pengiriman', 'alamat', 'bank_tujuan', 'bukti_pembayaran']);
        });
    }
};
