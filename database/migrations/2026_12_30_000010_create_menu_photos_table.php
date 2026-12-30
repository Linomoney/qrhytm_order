<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menu_photos')) {
            return;
        }

        Schema::create('menu_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->unique()->constrained('menu')->cascadeOnDelete();
            $table->string('mime_type', 50);
            $table->longText('data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_photos');
    }
};
