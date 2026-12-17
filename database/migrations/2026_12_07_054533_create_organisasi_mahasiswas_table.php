<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisasi_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('id_registrasi_mahasiswa')->index();
            $table->string('nim');
            $table->string('nama_mahasiswa');
            $table->string('id_prodi');

            // Data Utama Organisasi
            $table->string('nama_organisasi');
            $table->enum('tingkat_organisasi', [
                'Program Studi',
                'Fakultas',
                'Universitas',
                'Regional / Daerah',
                'Nasional',
                'Internasional'
            ]);
            $table->enum('jenis_organisasi', [
                'Intra Kampus (BEM/DPM/HMJ/UKM)',
                'Ekstra Kampus / Kemasyarakatan',
                'Profesi / Keilmuan',
                'Lainnya'
            ]);
            $table->enum('jabatan', [
                'Ketua Umum',
                'Wakil Ketua',
                'Sekretaris',
                'Bendahara',
                'Ketua Bidang',
                'Anggota'
            ]);
            $table->year('tahun_kepengurusan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->string('file_sk')->nullable();

            // Status Approval Berlapis (Sama dengan prestasi_mahasiswa)
            $table->integer('approved')
                ->default(0)
                ->comment('0: Belum Disetujui, 1: Approved Prodi, 2: Approved Fakultas, 3: Approved Ditmawa/Selesai, 97: Decline Prodi, 98: Decline Fakultas, 99: Decline Ditmawa');
            $table->text('alasan_penolakan')->nullable();

            // Status Sinkronisasi PD Unsri (Tanpa Feeder / Simkatmawa)
            $table->boolean('is_sync_pdunsri')->default(false);
            $table->string('id_pdunsri')->nullable();
            $table->timestamp('synced_at')->nullable();

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('id_registrasi_mahasiswa')->references('id_registrasi_mahasiswa')->on('riwayat_pendidikans')->onDelete('cascade');

            $table->foreign('id_prodi')->references('id_prodi')->on('program_studis')->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi_mahasiswas');
    }
};