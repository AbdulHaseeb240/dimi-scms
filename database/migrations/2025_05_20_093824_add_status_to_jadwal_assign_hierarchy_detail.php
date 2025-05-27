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
        Schema::table('jadwal_assign_hierarchy_detail', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('jadwal_assign_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_assign_hierarchy_detail', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
