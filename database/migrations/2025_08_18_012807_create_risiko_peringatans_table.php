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
        Schema::create('risiko_peringatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('risikoId')->constrained('risikos', 'id');
            $table->string('notisPeringatanFile');
            $table->string('notisPeringatanPath');
            $table->string('mimeType');
            $table->date('tarikhSuratDikeluarkan');
            $table->string('peringkat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risiko_peringatans');
    }
};
