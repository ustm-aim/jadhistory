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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kakitanganId')->constrained('kakitangans', 'id')->onDelete('cascade');
            $table->foreignId('wilayahId')->constrained('wilayahs', 'id');
            $table->foreignId('cawanganId')->constrained('cawangans', 'id');
            $table->foreignId('bahagianId')->constrained('bahagians', 'id');
            $table->foreignId('jabatanId')->constrained('jabatans', 'id');
            $table->foreignId('unitId')->constrained('units', 'id');
            $table->foreignId('jenisAuditId')->constrained('jenis_audits', 'id');
            $table->foreignId('skopSemakanId')->constrained('skop_semakans', 'id')->onDelete('cascade');
            $table->foreignId('skopKriteriaId')->constrained('skop_kriterias', 'id')->onDelete('cascade');
            $table->foreignId('kriteriaKetidakpatuhanId')->constrained('kriteria_ketidakpatuhans', 'id')->onDelete('cascade');
            $table->enum('tahapRisikoAudit', ['PENIPUAN', 'SERAH DOKUMEN', 'BIASA']);
            $table->date('tarikhAudit');
            $table->string('catatanAudit')->nullable();
            $table->string('jawatanKakitangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
