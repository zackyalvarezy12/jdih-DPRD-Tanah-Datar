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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            // Tipe dokumen utama
            $table->enum('document_type', [
                'peraturan',        // Peraturan
                'monografi',        // Monografi Hukum
                'artikel',          // Artikel
                'yurisprudensi',    // Yurisprudensi
                'umum',             // Umum/Lainnya
            ])->default('peraturan');

            // Kelompok asal peraturan
            $table->enum('group', [
                'pusat',    // Peraturan Pusat
                'provinsi', // Peraturan Provinsi
                'daerah',   // Peraturan Daerah
                'dewan',    // Peraturan/Keputusan DPRD
                'lainnya',  // Buku, Referensi, dll
            ])->default('pusat');

            $table->string('icon')->nullable();         // Nama icon (heroicons)
            $table->string('color')->nullable();         // Warna badge hex
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
