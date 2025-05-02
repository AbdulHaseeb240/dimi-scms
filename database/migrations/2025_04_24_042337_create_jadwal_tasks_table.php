<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('heading');
            $table->integer('work_type');
            $table->integer('level_task');
            $table->integer('meeting_type')->nullable();
            $table->string('pms_country_id')->nullable();
            $table->integer('client_id')->nullable();
            $table->json('department_ids')->nullable();
            $table->integer('level')->nullable();
            $table->integer('work_time');
            $table->integer('reply_option');
            $table->integer('target')->nullable();
            $table->boolean('travel_expenses');
            $table->integer('numbering_formula');
            $table->integer('duration');
            $table->json('point_settings');
            $table->json('selected_question');
            $table->boolean('is_enable')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tasks');
    }
};