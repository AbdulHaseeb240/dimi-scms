<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalOptionsTable extends Migration
{
    // Yeh function database mein naya table banata hai jab migration run hoti hai.
    public function up()
    {
        // 'jadwal_options' naam ka table banaya jata hai.
        Schema::create('jadwal_options', function (Blueprint $table) {
            // Har row ke liye ek unique ID banega.
            $table->id();
            // 'name' column mein option ka naam store hoga (e.g., "Alabama").
            $table->string('name');
            // 'value' column mein option ka value store hoga (e.g., 10).
            $table->integer('value');
            // 'created_at' aur 'updated_at' timestamps ke liye.
            $table->timestamps();
        });
    }

    // Yeh function table ko delete karta hai agar migration rollback hoti hai.
    public function down()
    {
        Schema::dropIfExists('jadwal_options');
    }
}
