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
        Schema::table('news', function (Blueprint $table) {
            $table->index('is_published');
            $table->index(['is_published', 'type']);
            $table->index('published_at');
        });

        Schema::table('infographics', function (Blueprint $table) {
            $table->index('is_published');
            $table->index('created_at');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->index('is_published');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->index('is_published');
        });

        Schema::table('agendas', function (Blueprint $table) {
            $table->index('is_published');
            $table->index(['is_published', 'start_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropIndex(['is_published', 'type']);
            $table->dropIndex(['published_at']);
        });

        Schema::table('infographics', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
        });

        Schema::table('agendas', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropIndex(['is_published', 'start_datetime']);
        });
    }
};
