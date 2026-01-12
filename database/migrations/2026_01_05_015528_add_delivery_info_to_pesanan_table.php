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
    Schema::table('pesanans', function (Blueprint $table) { // <--- Tambahkan 's'
        $table->string('metode_pengiriman')->nullable()->after('status'); 
        // Pastikan nama kolom 'status' atau 'status_pesanan' sesuai tabel Anda
        // ...
    });
}

public function down()
{
    Schema::table('pesanans', function (Blueprint $table) { // <--- Tambahkan 's' juga disini
        $table->dropColumn('metode_pengiriman');
        // ...
    });
}
};
