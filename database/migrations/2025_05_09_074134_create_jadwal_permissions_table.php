<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalPermissionsTable extends Migration
{
    public function up()
    {
        Schema::create('jadwal_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role_selection');
            $table->unsignedBigInteger('pms_country_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('level');
            $table->json('hierarchy_levels');
            $table->unsignedTinyInteger('ad_month');
            $table->unsignedSmallInteger('ad_year');
            $table->unsignedTinyInteger('jadwal_permission');
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwal_permissions');
    }
}
