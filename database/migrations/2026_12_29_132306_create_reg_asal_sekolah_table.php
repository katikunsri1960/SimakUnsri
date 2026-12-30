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
        Schema::create('reg_asal_sekolah', function (Blueprint $table) {
            $table->id();
            $table->string('id_registrasi_mahasiswa');
            $table->string('id_prodi');
            $table->string('nama_program_studi')->nullable();
            $table->string('nim')->index();
            $table->string('npsn')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('thn_lulus', 4)->nullable();
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('id_registrasi_mahasiswa')
                  ->references('id_registrasi_mahasiswa')
                  ->on('riwayat_pendidikans')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreign('id_prodi')
                  ->references('id_prodi')
                  ->on('program_studis')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reg_asal_sekolah');
    }
};