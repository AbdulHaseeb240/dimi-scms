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
        Schema::create('jadwal_assigns', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->integer('month');
            $table->string('role_selection');
            $table->integer('pms_country_id');
            $table->integer('client_id');
            $table->integer('department_id')->nullable();
            $table->integer('level');
            $table->foreignId('jadwal_id')->constrained('jadwal_list')->cascadeOnDelete();
            $table->foreignId('hierarchy_detail_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('jd_assigns');
    }
};
