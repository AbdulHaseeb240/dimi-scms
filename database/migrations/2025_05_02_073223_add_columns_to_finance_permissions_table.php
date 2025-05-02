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
        Schema::table('finance_permissions', function (Blueprint $table) {
            $table->integer('year')->after('id');
            $table->integer('month')->after('year');
            $table->string('role_selection')->after('month');
            $table->integer('pms_country_id')->after('role_selection');
            $table->integer('client_id')->after('pms_country_id');
            $table->integer('department_id')->nullable()->after('client_id');
            $table->integer('level')->after('department_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_permissions', function (Blueprint $table) {
            //
        });
    }
};
