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
    Schema::table('orders', function (Blueprint $table) {
        // Kolom untuk token pembayaran (popup Midtrans)
        $table->string('snap_token')->nullable()->after('total_price'); 

        // Kolom Status (PENGGANTI BUKTI TRANSAKSI)
        // Default 'pending' (belum bayar), nanti berubah jadi 'settlement' (lunas)
        $table->string('transaction_status')->default('pending')->after('snap_token');

        // Opsional: Simpan tipe pembayaran (Gopay, BRI, dll)
        $table->string('payment_type')->nullable()->after('transaction_status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
