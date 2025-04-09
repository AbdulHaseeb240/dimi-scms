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
        Schema::create('petrol_prices', function (Blueprint $table) {
            $table->id(); // id - Primary Key, Auto Increment
            $table->date('date'); // date
            $table->integer('price'); // price
            $table->integer('month'); // month
            $table->year('year'); // year
            $table->integer('ym_index'); // ym_index
            $table->tinyInteger('is_enable')->default(1); // is_enable (default = 1)
            $table->unsignedBigInteger('created_by')->nullable(); // created_by
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petrol_prices');
    }
};
