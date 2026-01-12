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
    Schema::create('carts', function (Blueprint $table) {
        $table->id();
        
        // GUNAKAN CARA INI (LEBIH AMAN):
        // Laravel akan otomatis membuat ini jadi Unsigned Big Integer
        // dan langsung menghubungkannya ke tabel 'users'
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // Untuk menu, kita arahkan ke tabel 'menu' (sesuai database Anda yg sebelumnya)
        $table->foreignId('menu_id')->constrained('menu')->onDelete('cascade');
        
        $table->integer('jumlah');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
