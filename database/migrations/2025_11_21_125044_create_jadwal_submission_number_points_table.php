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
        Schema::create('jadwal_submission_number_points', function (Blueprint $table) {
            $table->id();
    
            $table->integer('submission_id')->unsigned(); // FK column
    
            $table->integer('day_to')->unsigned();
            $table->integer('day_from')->unsigned();
            $table->integer('number_obtain')->unsigned();
            $table->string('status');
    
            //  Add Foreign Key HERE
            $table->foreign('submission_id')
                  ->references('id')
                  ->on('jadwal_submission_numbers')
                  ->onDelete('cascade');
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_submission_number_points');
    }
};
