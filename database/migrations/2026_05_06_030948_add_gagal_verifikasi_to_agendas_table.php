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
        Schema::table('agendas', function (Blueprint $table) {
            $table->enum('status', ['akan_datang', 'berlangsung', 'selesai', 'gagal_verifikasi'])->default('akan_datang')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->enum('status', ['akan_datang', 'berlangsung', 'selesai'])->default('akan_datang')->change();
        });
    }
};
