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
        Schema::create('jadwal_submission_details', function (Blueprint $table) {
            $table->id();
            $table->integer('jadwal_type');
            $table->integer('month');
            $table->integer('year');
            $table->string('ym_index',6);
            $table->integer('numbers');
            $table->date('submission_date');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_submission_details');
    }
};
