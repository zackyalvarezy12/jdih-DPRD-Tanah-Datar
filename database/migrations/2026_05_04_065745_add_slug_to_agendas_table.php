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
            if (!Schema::hasColumn('agendas', 'slug')) {
                $table->string('slug')->nullable()->after('title')->unique();
            }
            if (!Schema::hasColumn('agendas', 'pic')) {
                $table->string('pic')->nullable()->after('organizer');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            if (Schema::hasColumn('agendas', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('agendas', 'pic')) {
                $table->dropColumn('pic');
            }
        });
    }
};
