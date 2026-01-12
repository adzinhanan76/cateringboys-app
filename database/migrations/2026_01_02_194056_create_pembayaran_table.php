<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            
            // --- PERBAIKAN DI SINI ---
            // Arahkan 'pesanan_id' ke tabel 'pesanans' (pakai 's')
            $table->foreignId('pesanan_id')->constrained('pesanans')->onDelete('cascade');
            
            $table->string('metode_pembayaran'); // transfer, e-wallet, cod, dll
            $table->string('status_pembayaran')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};