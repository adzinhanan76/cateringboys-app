<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('pesanans', function (Blueprint $table) {
        // Cek dulu agar tidak error jika kolom sudah ada
        if (!Schema::hasColumn('pesanans', 'metode_pengiriman')) {
            $table->string('metode_pengiriman')->default('pickup'); // 'pickup' atau 'delivery'
        }
        if (!Schema::hasColumn('pesanans', 'alamat_pengiriman')) {
            $table->text('alamat_pengiriman')->nullable();
        }
        if (!Schema::hasColumn('pesanans', 'no_hp')) {
            $table->string('no_hp')->nullable();
        }
        if (!Schema::hasColumn('pesanans', 'catatan')) {
            $table->text('catatan')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
