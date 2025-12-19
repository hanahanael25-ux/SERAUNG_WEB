<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // User pemilik cart
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Item / menu yang dipesan
            $table->foreignId('menu_id')
                  ->constrained('menus')
                  ->onDelete('cascade');

            // Nama item — disimpan untuk jaga2 jika item berubah nama
            $table->string('item_name');

            // Harga saat dimasukkan ke keranjang
            $table->integer('price');

            // Jumlah pesanan
            $table->integer('quantity')->default(1);

            // Catatan tambahan dari customer (request pedas, kuah banyak, dll)
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
