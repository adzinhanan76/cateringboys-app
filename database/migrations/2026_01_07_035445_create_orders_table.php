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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('name'); // Nama pemesan
        $table->string('phone'); // No HP
        $table->text('address')->nullable(); // Alamat (opsional jika ambil sendiri)
        $table->string('shipping_method'); // 'pickup' atau 'delivery'
        $table->decimal('total_price', 15, 2);
        $table->enum('status', ['unpaid', 'paid', 'processing', 'completed', 'cancelled'])->default('unpaid');
        $table->string('snap_token')->nullable(); // Token Midtrans
        $table->text('note')->nullable(); // Catatan pesanan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
