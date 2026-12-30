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
        Schema::create('sekolah', function (Blueprint $table) {
            $table->integer('id', true); // int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->string('kode_kecamatan', 10)->index();
            $table->string('npsn', 20)->unique();
            $table->string('nama', 255);
            $table->text('alamat');
            $table->string('kelurahan', 255);
            $table->string('status', 20);
            $table->timestamps();

            // Foreign Key ke tabel wilayahs (sesuaikan nama tabel jika berbeda, misal: 'wilayah')
            $table->foreign('kode_kecamatan')
                  ->references('id_wilayah')
                  ->on('wilayahs')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sekolah');
    }
};