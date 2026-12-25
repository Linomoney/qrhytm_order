<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel detail item pesanan (snapshot nama & harga saat checkout agar aman
     * jika harga menu berubah di kemudian hari).
     */
    public function up(): void
    {
        Schema::create('order_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('order')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menu')->nullOnDelete();
            $table->string('menu_name');
            $table->unsignedInteger('unit_price');
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('subtotal');
            $table->string('notes')->nullable(); // Contoh: "pedas sedang, tanpa timun"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item');
    }
};

