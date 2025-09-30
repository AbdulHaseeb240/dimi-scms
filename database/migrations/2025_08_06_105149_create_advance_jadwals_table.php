<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvanceJadwalsTable extends Migration
{
    public function up()
    {
        Schema::create('advance_jadwals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('role_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('client_id')->nullable();
            $table->integer('user_dept_id')->nullable();
            $table->integer('org_hier_level_id')->nullable();
            $table->integer('hierarchy_details')->nullable();
            $table->date('date');
            $table->string('work');
            $table->unsignedBigInteger('task_id')->nullable();
            $table->string('place');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->text('more_info')->nullable();  
            $table->string('reply_value');
            $table->json('comparison_data');
            $table->json('question_answers');
            $table->boolean('is_practical')->default(0);
            $table->boolean('is_change')->default(0);
            $table->text('history')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('advance_jadwals');
    }
}