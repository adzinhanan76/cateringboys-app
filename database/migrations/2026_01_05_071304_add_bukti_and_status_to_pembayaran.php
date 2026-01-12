<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            // 1. Tambah kolom BUKTI PEMBAYARAN (ini yang bikin error sekarang)
            if (!Schema::hasColumn('pembayaran', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran')->nullable();
            }

            // 2. Tambah kolom STATUS PEMBAYARAN (jaga-jaga biar ga error lagi)
            if (!Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                $table->string('status_pembayaran')->default('Menunggu')->after('bukti_pembayaran');
            }
        });
    }

    public function down()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['bukti_pembayaran', 'status_pembayaran']);
        });
    }
};