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

            // Pemilik pesanan (user)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Total harga seluruh pesanan
            $table->integer('total_price');

            // Status pesanan
            // pending = belum dibayar
            // paid = sudah dibayar
            // processing = sedang dibuat
            // completed = selesai
            $table->string('status')->default('pending');

            // Optional catatan pesanan (misal: tanpa sambal, kuahnya banyak, dll)
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
