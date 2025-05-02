<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::table('finance_permissions', function (Blueprint $table) {
            $table->dropColumn(['year', 'month']);
        });
    }

   
    public function down(): void
    {
        Schema::table('finance_permissions', function (Blueprint $table) {
            
        });
    }
};
