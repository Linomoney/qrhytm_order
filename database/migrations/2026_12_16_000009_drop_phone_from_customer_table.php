<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom phone dari tabel customer karena pelanggan cukup mengisi nama saat checkout.
     */
    public function up(): void
    {
        if (Schema::hasColumn('customer', 'phone')) {
            Schema::table('customer', function (Blueprint $table) {
                $table->dropUnique(['phone']);
                $table->dropColumn('phone');
            });
        }
    }

    public function down(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->unique()->after('name');
        });
    }
};

