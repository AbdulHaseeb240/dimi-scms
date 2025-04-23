<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('welcome_messages', function (Blueprint $table) {
            $table->id();
            $table->text('message');
            $table->string('image_path');
            $table->integer('is_enable')->default(1);
            $table->timestamps();
        });
    }

   
    
    public function down(): void
    {
        Schema::dropIfExists('welcome_messages');
    }
};
