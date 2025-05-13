<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_task_id');
            $table->unsignedBigInteger('question_id');
            $table->timestamps();

            $table->foreign('jadwal_task_id')->references('id')->on('jadwal_tasks')->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_questions');
    }
};