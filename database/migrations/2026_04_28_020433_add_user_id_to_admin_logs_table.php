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
        Schema::table('admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_logs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');
            }
            if (!Schema::hasColumn('admin_logs', 'action')) {
                $table->string('action')->after('user_id');
            }
            if (!Schema::hasColumn('admin_logs', 'model')) {
                $table->string('model')->after('action');
            }
            if (!Schema::hasColumn('admin_logs', 'model_id')) {
                $table->unsignedBigInteger('model_id')->nullable()->after('model');
            }
            if (!Schema::hasColumn('admin_logs', 'description')) {
                $table->text('description')->after('model_id');
            }
            if (!Schema::hasColumn('admin_logs', 'ip_address')) {
                $table->string('ip_address', 45)->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admin_logs', function (Blueprint $table) {
            if (Schema::hasColumn('admin_logs', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('admin_logs', 'action')) {
                $table->dropColumn('action');
            }
            if (Schema::hasColumn('admin_logs', 'model')) {
                $table->dropColumn('model');
            }
            if (Schema::hasColumn('admin_logs', 'model_id')) {
                $table->dropColumn('model_id');
            }
            if (Schema::hasColumn('admin_logs', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('admin_logs', 'ip_address')) {
                $table->dropColumn('ip_address');
            }
        });
    }
};
