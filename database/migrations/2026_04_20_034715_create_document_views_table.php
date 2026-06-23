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
       Schema::create('document_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45);
            $table->string('device')->nullable();
            $table->date('view_date');
            $table->timestamp('viewed_at')->useCurrent();

            $table->index(['document_id', 'view_date']);
            // Satu IP hanya dihitung sekali per hari per dokumen
            $table->unique(['document_id', 'ip_address', 'view_date']);
        });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_views');
    }
};
