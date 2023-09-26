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
            $table->foreignId('kakitanganId')->constrained('kakitangans', 'id');
            $table->foreignId('jenisAuditId')->constrained('jenis_audits', 'id');
            $table->foreignId('skopKriteriaId')->constrained('skop_kriterias', 'id');
            $table->foreignId('skopSemakanId')->constrained('skop_semakans', 'id');
            $table->foreignId('kriteriaKetidakpatuhanId')->constrained('kriteria_ketidakpatuhans', 'id');
            $table->string('risikoAudit');
            $table->year('tahunAudit');
            $table->string('tajukAudit');
            $table->string('catatanAudit');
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
