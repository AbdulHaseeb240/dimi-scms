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
        Schema::table('task_update_counts', function (Blueprint $table) {
            $table->integer('user_id')->after('id');
            $table->integer('role_id')->after('user_id');
            $table->string('country_id')->after('role_id');      // comma-separated IDs
            $table->string('client_id')->after('country_id');    // comma-separated IDs
            $table->string('user_dept_id')->nullable()->after('client_id');  // comma-separated, nullable
            $table->integer('org_hier_level_id')->nullable()->after('user_dept_id');
            $table->string('hierarchy_details')->nullable()->after('org_hier_level_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('task_update_count', function (Blueprint $table) {
            $table->dropColumn([
                'user_id',
                'role_id',
                'country_id',
                'client_id',
                'user_dept_id',
                'org_hier_level_id',
                'hierarchy_details'
            ]);
        });
    }
};
