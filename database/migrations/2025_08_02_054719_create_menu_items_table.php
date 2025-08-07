<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama rasa eskrim
            $table->text('description')->nullable(); // Deskripsi singkat, bisa kosong
            $table->decimal('price', 8, 2); // Harga, 8 digit total, 2 di belakang koma
            $table->string('image')->nullable(); // Path gambar (opsional), bisa kosong
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};