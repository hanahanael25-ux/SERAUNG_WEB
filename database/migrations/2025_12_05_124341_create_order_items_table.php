<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel orders
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // Relasi ke tabel menus (menu yang dipesan)
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');

            // Nama menu disimpan agar tidak berubah meski menu diupdate
            $table->string('item_name');

            // Harga satuan pada saat order dilakukan (prijs historis)
            $table->integer('price');

            // Jumlah item
            $table->integer('quantity')->default(1);

            // Catatan tiap item (misal: pedes, kuah lebih, tanpa bawang)
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
