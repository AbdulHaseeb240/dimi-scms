<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_task_id');
            $table->unsignedBigInteger('department_id');
            $table->timestamps();

            $table->foreign('jadwal_task_id')->references('id')->on('jadwal_tasks')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_departments');
    }
};