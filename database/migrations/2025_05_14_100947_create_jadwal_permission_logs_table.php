<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalPermissionLogsTable extends Migration
{
    public function up()
    {
        Schema::create('jadwal_permission_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_permission_id');
            $table->integer('old_permission')->nullable();
            $table->text('old_reason')->nullable();
            $table->integer('new_permission')->nullable();
            $table->text('new_reason')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('jadwal_permission_id')
                  ->references('id')
                  ->on('jadwal_permissions')
                  ->onDelete('cascade');
            $table->foreign('updated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwal_permission_logs');
    }
}