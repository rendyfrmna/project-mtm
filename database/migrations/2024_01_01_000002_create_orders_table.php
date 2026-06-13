<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('total_harga', 10, 2);
            $table->decimal('ongkir', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2);
            $table->enum('status_order', ['pending','diproses','dikirim','selesai','dibatalkan'])->default('pending');
            $table->enum('status_pembayaran', ['belum_bayar','pending','lunas','gagal'])->default('belum_bayar');
            $table->string('snap_token')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('catatan')->nullable();
            $table->text('alamat_pengiriman');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};