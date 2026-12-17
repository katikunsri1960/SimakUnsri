<?php

namespace App\Models\Mahasiswa;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganisasiMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'organisasi_mahasiswas';

    public const TINGKAT_LIST = [
        'Program Studi',
        'Fakultas',
        'Universitas',
        'Regional / Daerah',
        'Nasional',
        'Internasional',
    ];

    public const JENIS_LIST = [
        'Intra Kampus (BEM/DPM/HMJ/UKM)',
        'Ekstra Kampus / Kemasyarakatan',
        'Profesi / Keilmuan',
        'Lainnya',
    ];

    public const JABATAN_LIST = [
        'Ketua Umum',
        'Wakil Ketua',
        'Sekretaris',
        'Bendahara',
        'Ketua Bidang',
        'Anggota',
    ];

    protected $fillable = [
        'id_registrasi_mahasiswa',
        'nim',
        'nama_mahasiswa',
        'id_prodi',
        'nama_organisasi',
        'tingkat_organisasi',
        'jenis_organisasi',
        'jabatan',
        'tahun_kepengurusan',
        'tanggal_mulai',
        'tanggal_selesai',
        'nomor_sk',
        'file_sk',
        'approved',
        'alasan_penolakan',
        'is_sync_pdunsri',
        'id_pdunsri',
        'synced_at',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'approved'        => 'integer',
        'is_sync_pdunsri' => 'boolean',
        'synced_at'       => 'datetime',
    ];

    public function riwayatPendidikan()
    {
        return $this->belongsTo(RiwayatPendidikan::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_prodi', 'id_prodi');
    }
}