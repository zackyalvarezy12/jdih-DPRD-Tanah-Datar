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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('abstract')->nullable();
            $table->string('document_number')->nullable();  // Nomor dokumen resmi
            $table->year('year')->nullable();
            $table->date('date_issued')->nullable();         // Tanggal ditetapkan
            $table->date('date_effective')->nullable();      // Tanggal berlaku

            $table->enum('status', ['aktif', 'dicabut', 'diubah'])->default('aktif');
            $table->string('source')->nullable();            // Lembaga penerbit
            $table->json('tags')->nullable();

            // File PDF — path disimpan terenkripsi
            $table->text('encrypted_file_path')->nullable();
            $table->unsignedBigInteger('file_size')->nullable(); // bytes
            $table->string('file_original_name')->nullable();

            $table->string('thumbnail')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('download_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'is_published']);
            $table->index(['year', 'status']);
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
