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
        Schema::table('aktiviti_semakans', function (Blueprint $table) {
            $table->foreignId('skopKriteriaId')->constrained('skop_kriterias', 'id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aktiviti_semakans', function (Blueprint $table) {
            //
        });
    }
};
