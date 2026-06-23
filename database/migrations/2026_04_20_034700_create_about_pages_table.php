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
       Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->enum('page_key', [
                'dasar_hukum',
                'visi_misi',
                'struktur_organisasi',
                'sejarah',
            ])->unique();
            $table->string('title');
            $table->longText('content');            // Rich text / HTML
            $table->string('image')->nullable();    // Gambar opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
