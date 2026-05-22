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
        /*
            foreignId('kat_id')
            idegen kulcs mező
            constrained('kategoriak')
            a kategoriak.id-re mutat
            nullOnDelete()
            ha törlöd a kategóriát → recept marad, csak kat_id = null
        */
        Schema::create('receptek', function (Blueprint $table) {
            $table->id();
            $table->string('nev');
            $table->foreignId('kat_id')
                ->constrained('kategoriak')
                ->nullOnDelete();
            $table->string('kep_eleresi_ut')->nullable();
            $table->text('leiras');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recepts');
    }
};
