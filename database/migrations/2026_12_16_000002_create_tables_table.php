<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel meja: menyimpan nomor meja dan slug QR Code (mengarah ke /menu?table=05).
     */
    public function up(): void
    {
        Schema::create('table', function (Blueprint $table) {
            $table->id();
            $table->string('table_number', 10)->unique(); // Contoh: 01, 02, 05
            $table->string('qr_slug', 50)->unique();      // Contoh: meja-01, meja-05
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table');
    }
};

