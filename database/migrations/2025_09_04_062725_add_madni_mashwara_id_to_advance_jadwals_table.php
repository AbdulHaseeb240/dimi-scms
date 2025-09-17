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
        Schema::table('advance_jadwals', function (Blueprint $table) {
            $table->unsignedBigInteger('madni_mashwara_id')->nullable()->after('task_id');
            $table->foreign('madni_mashwara_id')->references('id')->on('madani_mashwaras')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advance_jadwals', function (Blueprint $table) {
            $table->dropForeign(['madni_mashwara_id']); 
            $table->dropColumn('madni_mashwara_id');
        });
    }
};
