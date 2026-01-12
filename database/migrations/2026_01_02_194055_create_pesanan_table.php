<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PERHATIKAN: Kita pakai nama 'pesanans' (plural/jamak)
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            
            // Foreign key ke user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->date('tanggal_pesan');
            $table->integer('total_harga');
            
            // --- TAMBAHKAN KOLOM STATUS DI SINI ---
            $table->string('status')->default('Menunggu Pembayaran');
            // --------------------------------------

            $table->string('bukti_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};