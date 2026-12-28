<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SemesterAktif;
use App\Models\Mahasiswa\RiwayatPendidikan;
use Carbon\Carbon;

class LainLainController extends Controller
{
    public function tataTertib()
    {
        // if (!now()->isSameDay('2026-12-23')) {
        //     return redirect()->route('mahasiswa.dashboard')
        //         ->with('error', 'Pemilihan Presiden Mahasiswa hanya dapat diakses pada tanggal 17 Desember 2026.');
        // }

        return view('mahasiswa.lain-lain.pemilihan-presma.tata-tertib');
    }
    /**
     * Tampilkan halaman portal e-voting pemilihan Presiden Mahasiswa.
     */
    public function index()
    {
        $id_reg_mhs = auth()->user()->fk_id;
        $semester_aktif = SemesterAktif::first()->id_semester;

        if (!now()->isSameDay('2026-12-23')) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Pemilihan Presiden Mahasiswa hanya dapat diakses pada tanggal 23 Desember 2026.');
        }

        // Ambil riwayat pendidikan mahasiswa beserta relasi prodi
        $riwayat = RiwayatPendidikan::with('prodi')
            ->where('id_registrasi_mahasiswa', $id_reg_mhs)
            ->first();

        // Cek apakah mahasiswa ditemukan dan jenjang pendidikannya S1 atau D3
        $jenjang = strtoupper($riwayat->prodi->nama_jenjang_pendidikan);
        // $jenjang='S2';
        if (!$riwayat || !in_array($jenjang, ['S1', 'D3'])) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Pemilihan Presiden Mahasiswa hanya diperuntukkan bagi mahasiswa jenjang S1 dan D3.');
        }

        // dd($jenjang);

        // 1. Ambil data kandidat paslon dikelompokkan per no_urut
        $kandidats = DB::table('presma_kandidats')
                    ->orderBy('no_urut', 'ASC')
                    ->get()
                    ->groupBy('no_urut');

        $dataPaslon = [];
        foreach ($kandidats as $noUrut => $paslon) {
            $capresma = $paslon->firstWhere('posisi', 'capresma');
            $cawapresma = $paslon->firstWhere('posisi', 'cawapresma');

            $dataDukung = DB::table('presma_data_dukungs')
                ->where('no_urut', $noUrut)
                ->pluck('deskripsi', 'kategori');

            $dataPaslon[] = (object) [
                'no_urut'    => $noUrut,
                'capresma'   => $capresma,
                'cawapresma' => $cawapresma,
                'visi'       => $dataDukung['visi'] ?? '-',
                'misi'       => $dataDukung['misi'] ?? '-',
                'foto'       => $dataDukung['foto'] ?? null,
                'video'      => $dataDukung['video'] ?? null,
                'berkas'     => $dataDukung['berkas'] ?? null,
            ];
        }

        // 2. Cek apakah mahasiswa ini sudah memberikan suara di semester AKTIF
        $alreadyVoted = DB::table('presma_votes')
            ->where('id_registrasi_mahasiswa', $riwayat->id_registrasi_mahasiswa)
            ->where('id_semester', $semester_aktif)
            ->first();

        return view('mahasiswa.lain-lain.pemilihan-presma.index', [
            'kandidat'        => collect($dataPaslon),
            'alreadyVoted'    => $alreadyVoted,
            'idSemesterAktif' => $semester_aktif,
        ]);
    }

    /**
     * Proses pengiriman suara (Vote) mahasiswa.
     */
    public function vote(Request $request)
    {
        // if (!now()->isSameDay('2026-12-23')) {
        //     return redirect()->route('mahasiswa.dashboard')
        //         ->with('error', 'Waktu pemilihan Presiden Mahasiswa sudah ditutup atau belum dibuka.');
        // }

        $sekarang = now('Asia/Jakarta');
        $mulai = Carbon::createFromFormat('Y-m-d H:i:s', '2026-12-23 00:00:00', 'Asia/Jakarta');
        $selesai = Carbon::createFromFormat('Y-m-d H:i:s', '2026-12-23 16:00:00', 'Asia/Jakarta');

        if ($sekarang->lt($mulai)) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Waktu pemilihan Ketua dan Wakil Ketua BEM Universitas Sriwijaya 2027 belum dibuka.');
        }

        if ($sekarang->gt($selesai)) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Waktu pemilihan Ketua dan Wakil Ketua BEM Universitas Sriwijaya 2027 sudah ditutup.');
        }
        
        $request->validate([
            'no_urut' => 'required|numeric|exists:presma_kandidats,no_urut',
        ]);

        $id_reg_mhs = auth()->user()->fk_id;
        $semester_aktif = SemesterAktif::first()->id_semester;

        // Ambil riwayat pendidikan mahasiswa yang sedang login
        $riwayat = RiwayatPendidikan::where('id_registrasi_mahasiswa', $id_reg_mhs)->first();

        if (!$riwayat) {
            return redirect()
                ->back()
                ->with('error', 'Data riwayat pendidikan mahasiswa Anda tidak ditemukan!');
        }

        // Perbaikan: gunakan function is_null() standar PHP
        if (!is_null($riwayat->id_jenis_keluar)) {
            return redirect()
                ->back()
                ->with('error', 'Anda tidak berhak memilih karena status mahasiswa Anda sudah lulus / tidak aktif!');
        }

        // Proteksi server-side: Cek jika mahasiswa sudah vote pada semester aktif
        $existingVote = DB::table('presma_votes')
            ->where('id_registrasi_mahasiswa', $riwayat->id_registrasi_mahasiswa)
            ->where('id_semester', $semester_aktif)
            ->exists();

        if ($existingVote) {
            return redirect()
                ->back()
                ->with('error', 'Anda sudah menggunakan hak suara Anda pada semester ini!');
        }

        DB::beginTransaction();
        try {
            DB::table('presma_votes')->insert([
                'id_semester'             => $semester_aktif,
                'id_registrasi_mahasiswa' => $riwayat->id_registrasi_mahasiswa,
                'no_urut'                 => $request->no_urut,
                'created_at'              => now(),
                'updated_at'              => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('mahasiswa.lain-lain.presiden-mahasiswa.index')
                ->with('success', 'Suara Anda berhasil disimpan! Terima kasih telah berpartisipasi.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal memproses suara Anda: ' . $e->getMessage());
        }
    }
}