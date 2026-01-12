<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            
            // 1. Cek & Buat Kolom JENIS PEMBAYARAN (DP / Lunas)
            if (!Schema::hasColumn('pembayaran', 'jenis_pembayaran')) {
                $table->string('jenis_pembayaran')->nullable()->after('pesanan_id');
            }

            // 2. Cek & Buat Kolom JUMLAH DIBAYAR (Nominal Duit)
            if (!Schema::hasColumn('pembayaran', 'jumlah_dibayar')) {
                $table->decimal('jumlah_dibayar', 15, 2)->default(0)->after('jenis_pembayaran');
            }

            // 3. Cek & Buat Kolom SISA PEMBAYARAN
            if (!Schema::hasColumn('pembayaran', 'sisa_pembayaran')) {
                $table->decimal('sisa_pembayaran', 15, 2)->default(0)->after('jumlah_dibayar');
            }

            // 4. Cek & Buat Kolom BANK PENGIRIM (Info dari Form) - INI YANG PALING PENTING SEKARANG
            if (!Schema::hasColumn('pembayaran', 'bank_pengirim')) {
                $table->string('bank_pengirim')->nullable()->after('sisa_pembayaran');
            }

            // 5. Cek & Buat Kolom BANK TUJUAN
            if (!Schema::hasColumn('pembayaran', 'bank_tujuan')) {
                $table->string('bank_tujuan')->nullable()->after('bank_pengirim');
            }

            // 6. Cek & Buat Kolom BUKTI (Jaga-jaga)
            if (!Schema::hasColumn('pembayaran', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran')->nullable()->after('bank_tujuan');
            }

             // 7. Cek & Buat Kolom STATUS (Jaga-jaga)
             if (!Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                $table->string('status_pembayaran')->default('Menunggu')->after('bukti_pembayaran');
            }
        });
    }

    public function down()
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_pembayaran', 
                'jumlah_dibayar', 
                'sisa_pembayaran', 
                'bank_pengirim', 
                'bank_tujuan',
                'bukti_pembayaran',
                'status_pembayaran'
            ]);
        });
    }
};