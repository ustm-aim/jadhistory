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
        Schema::create('kakitangans', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('wilayahId')->constrained('wilayahs', 'id');
            // $table->foreignId('cawanganId')->constrained('cawangans', 'id');
            // $table->foreignId('bahagianId')->constrained('bahagians', 'id');
            // $table->foreignId('jabatanId')->constrained('jabatans', 'id');
            // $table->foreignId('unitId')->constrained('units', 'id');
            $table->string('namaKakitangan');
            $table->string('idKakitangan');
            // $table->string('jawatanKakitangan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kakitangans');
    }
};
