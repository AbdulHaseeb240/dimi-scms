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
        Schema::create('jadwal_submission_numbers', function (Blueprint $table) {
            $table->id();
    
            $table->integer('year')->unsigned();
            $table->integer('month')->unsigned();
            $table->string('role_selection');
            $table->integer('pms_country_id')->unsigned();
            $table->integer('client_id')->unsigned();
            $table->integer('department_id')->unsigned();
            $table->integer('level')->unsigned();
            $table->integer('jadwal_type')->unsigned();
            $table->integer('is_latest')->unsigned();
            $table->integer('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_submission_numbers');
    }
};
