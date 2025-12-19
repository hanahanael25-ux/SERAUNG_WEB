<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel carts
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');

            // Relasi menu asli
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');

            // Nama item
            $table->string('item_name');

            // Harga saat dimasukkan ke cart
            $table->integer('price');

            // Jumlah item
            $table->integer('quantity')->default(1);

            // Catatan customer
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
