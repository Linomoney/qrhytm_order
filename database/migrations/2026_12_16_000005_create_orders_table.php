<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pesanan utama: menyimpan antrean, kode pesanan unik (#QRH-YYYYMMDD-XXX),
     * total biaya, metode pembayaran, status pembayaran, dan progres pesanan.
     */
    public function up(): void
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customer')->cascadeOnDelete();
            $table->foreignId('table_id')->constrained('table')->restrictOnDelete();
            $table->unsignedInteger('queue_number'); // Nomor antrean harian (reset tiap hari)
            $table->string('order_number', 30)->unique(); // Format: #QRH-YYYYMMDD-XXX
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('service_fee')->default(0);
            $table->unsignedInteger('total');
            $table->enum('payment_method', ['qris', 'transfer_bank', 'e-wallet', 'tunai'])->default('qris');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('order_status', ['diterima', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'])->default('diterima');
            $table->text('notes')->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->default(15);
            $table->timestamps();

            $table->index(['payment_status', 'order_status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};

