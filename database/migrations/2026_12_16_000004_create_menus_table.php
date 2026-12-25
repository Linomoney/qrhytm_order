<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel menu makanan & minuman Warkop Rindang Teduh.
     */
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('category')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('price')->nullable(); // Dalam Rupiah; null jika belum ditetapkan
            $table->string('photo')->nullable();
            $table->enum('status', ['tersedia', 'habis'])->default('tersedia');
            $table->boolean('is_best_seller')->default(false);
            $table->string('badge', 50)->nullable(); // Contoh: "Best Seller", "Favorit"
            $table->timestamps();

            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};

