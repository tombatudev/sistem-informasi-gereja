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
        Schema::create('jemaat_keluarga', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            // Pastikan nama tabel yang dirujuk sesuai dengan yang Anda pilih di atas
            // Jika menggunakan Opsi A (keluargas):
            $table->foreignId('jemaat_id')->constrained('jemaats')->cascadeOnDelete();
            $table->foreignId('keluarga_id')->constrained('keluargas')->cascadeOnDelete();
            // Jika menggunakan Opsi B (keluarga):
            // $table->foreignId('jemaat_id')->constrained('jemaats')->cascadeOnDelete();
            // $table->foreignId('keluarga_id')->constrained('keluarga')->cascadeOnDelete();

            $table->string('status_dalam_keluarga'); // ayah, ibu, anak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jemaat_keluarga');
    }
};