<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_point_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_task_id');
            $table->integer('start');
            $table->integer('end');
            $table->integer('number_obtain');
            $table->integer('status');
            $table->timestamps();

            $table->foreign('jadwal_task_id')->references('id')->on('jadwal_tasks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_point_settings');
    }
};