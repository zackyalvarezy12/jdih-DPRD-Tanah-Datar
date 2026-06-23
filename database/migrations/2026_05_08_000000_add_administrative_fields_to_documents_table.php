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
        Schema::table('documents', function (Blueprint $table) {
            // Tempat Penetapan - lokasi dokumen ditetapkan (cth: Batusangkar)
            $table->string('place_of_establishment')->nullable()->after('source');

            // Pejabat Penandatangan - siapa yang menandatangani (cth: Ketua DPRD)
            $table->string('signing_official')->nullable()->after('place_of_establishment');

            // Nomor Lembaran Daerah - untuk Perda (cth: Lembaran Daerah Nomor 5 Tahun 2025)
            $table->string('regional_gazette_number')->nullable()->after('signing_official');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['place_of_establishment', 'signing_official', 'regional_gazette_number']);
        });
    }
};
