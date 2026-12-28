<?php

namespace App\Http\Controllers\DITMAWA;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa\RiwayatPendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\SemesterAktif;
use App\Models\PresmaVote;
use App\Models\PresmaKandidat;
use App\Models\PresmaDataDukung;

class PresmaController extends Controller
{
    /**
     * Tampilkan daftar kandidat dalam bentuk paslon.
     */
    public function index()
    {
        // Eager load relasi dataDukung pada kandidat
        $kandidatsRaw = PresmaKandidat::with('dataDukung')
            ->orderBy('no_urut', 'ASC')
            ->get()
            ->groupBy('no_urut');
        
        $data = [];
        foreach ($kandidatsRaw as $noUrut => $paslon) {
            $capresma   = $paslon->firstWhere('posisi', 'capresma');
            $cawapresma = $paslon->firstWhere('posisi', 'cawapresma');
            
            // Ambil data dukung dari relasi yang sudah di-eager-load
            $firstKandidat = $paslon->first();
            $dataDukungMap = $firstKandidat ? $firstKandidat->dataDukung->pluck('deskripsi', 'kategori') : collect();

            $data[] = (object) [
                'no_urut'    => $noUrut,
                'capresma'   => $capresma,
                'cawapresma' => $cawapresma,
                'visi'       => $dataDukungMap['visi'] ?? '-',
                'misi'       => $dataDukungMap['misi'] ?? '-',
                'foto'       => $dataDukungMap['foto'] ?? null,
                'video'      => $dataDukungMap['video'] ?? null,  // Link Video Kampanye
                'berkas'     => $dataDukungMap['berkas'] ?? null, // File Lampiran
            ];
        }

        return view('ditmawa.presiden-mahasiswa.index', ['kandidat' => collect($data)]);
    }

    public function create()
    {
        return view('ditmawa.presiden-mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_urut'                            => 'required|numeric|unique:presma_kandidats,no_urut',
            'id_registrasi_mahasiswa_capresma'   => 'required|string|max:255',
            'id_registrasi_mahasiswa_cawapresma' => 'required|string|max:255',
            'visi'                               => 'required|string',
            'misi'                               => 'required|string',
            'video'                              => 'nullable|url|max:255',
            'foto'                               => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'berkas_dukung'                      => 'required|file|mimes:pdf,zip,rar|max:5048',
        ]);

        DB::beginTransaction();
        try {
            // Cari data riwayat pendidikan mahasiswa
            $capresma = RiwayatPendidikan::where('id_registrasi_mahasiswa', $request->id_registrasi_mahasiswa_capresma)->first();
            $cawapresma = RiwayatPendidikan::where('id_registrasi_mahasiswa', $request->id_registrasi_mahasiswa_cawapresma)->first();

            if (!$capresma || !$cawapresma) {
                return redirect()->back()->withInput()->with('error', 'Data riwayat pendidikan mahasiswa tidak ditemukan!');
            }

            // 1. Insert Capresma & Cawapresma menggunakan Eloquent Model
            PresmaKandidat::create([
                'no_urut'                 => $request->no_urut,
                'id_registrasi_mahasiswa' => $capresma->id_registrasi_mahasiswa,
                'nim'                     => $capresma->nim,
                'nama_mahasiswa'          => $capresma->nama_mahasiswa,
                'posisi'                  => 'capresma',
            ]);

            PresmaKandidat::create([
                'no_urut'                 => $request->no_urut,
                'id_registrasi_mahasiswa' => $cawapresma->id_registrasi_mahasiswa,
                'nim'                     => $cawapresma->nim,
                'nama_mahasiswa'          => $cawapresma->nama_mahasiswa,
                'posisi'                  => 'cawapresma',
            ]);

            // 2. Insert Visi & Misi
            PresmaDataDukung::create([
                'no_urut'   => $request->no_urut,
                'kategori'  => 'visi',
                'deskripsi' => $request->visi,
            ]);

            PresmaDataDukung::create([
                'no_urut'   => $request->no_urut,
                'kategori'  => 'misi',
                'deskripsi' => $request->misi,
            ]);

            // 3. Insert Link Video (jika diisi)
            if ($request->filled('video')) {
                PresmaDataDukung::create([
                    'no_urut'   => $request->no_urut,
                    'kategori'  => 'video',
                    'deskripsi' => $request->video,
                ]);
            }

            // 4. Upload & Insert Foto
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('kandidat/foto', 'public');
                PresmaDataDukung::create([
                    'no_urut'   => $request->no_urut,
                    'kategori'  => 'foto',
                    'deskripsi' => $fotoPath,
                ]);
            }

            // 5. Upload & Insert Berkas Lampiran
            if ($request->hasFile('berkas_dukung')) {
                $berkasPath = $request->file('berkas_dukung')->store('kandidat/berkas', 'public');
                PresmaDataDukung::create([
                    'no_urut'   => $request->no_urut,
                    'kategori'  => 'berkas',
                    'deskripsi' => $berkasPath,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('ditmawa.presiden-mahasiswa.kandidat.index')
                ->with('success', 'Data kandidat berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan form edit kandidat berdasarkan no_urut.
     */
    public function edit($no_urut)
    {
        // Eager load dataDukung kandidat
        $kandidatGroup = PresmaKandidat::with('dataDukung')
            ->where('no_urut', $no_urut)
            ->get();

        if ($kandidatGroup->isEmpty()) {
            return redirect()
                ->route('ditmawa.presiden-mahasiswa.kandidat.index')
                ->with('error', 'Data kandidat tidak ditemukan!');
        }

        $capresma   = $kandidatGroup->firstWhere('posisi', 'capresma');
        $cawapresma = $kandidatGroup->firstWhere('posisi', 'cawapresma');

        $firstKandidat = $kandidatGroup->first();
        $dataDukungMap = $firstKandidat ? $firstKandidat->dataDukung->pluck('deskripsi', 'kategori') : collect();

        return view('ditmawa.presiden-mahasiswa.edit', [
            'no_urut'    => $no_urut,
            'capresma'   => $capresma,
            'cawapresma' => $cawapresma,
            'visi'       => $dataDukungMap['visi'] ?? '',
            'misi'       => $dataDukungMap['misi'] ?? '',
            'foto'       => $dataDukungMap['foto'] ?? null,
            'video'      => $dataDukungMap['video'] ?? null,  // Link Video
            'berkas'     => $dataDukungMap['berkas'] ?? null, // File Lampiran
        ]);
    }

    /**
     * Update data kandidat berdasarkan no_urut.
     */
    public function update(Request $request, $no_urut)
    {
        $request->validate([
            'no_urut'                            => 'required|numeric|unique:presma_kandidats,no_urut,' . $no_urut . ',no_urut',
            'id_registrasi_mahasiswa_capresma'   => 'required|string|max:255',
            'id_registrasi_mahasiswa_cawapresma' => 'required|string|max:255',
            'visi'                               => 'required|string',
            'misi'                               => 'required|string',
            'video'                              => 'nullable|url|max:255',
            'foto'                               => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'berkas_dukung'                      => 'nullable|file|mimes:pdf,zip,rar|max:5048',
        ]);

        DB::beginTransaction();
        try {
            $capresma = RiwayatPendidikan::where('id_registrasi_mahasiswa', $request->id_registrasi_mahasiswa_capresma)->first();
            $cawapresma = RiwayatPendidikan::where('id_registrasi_mahasiswa', $request->id_registrasi_mahasiswa_cawapresma)->first();

            if (!$capresma || !$cawapresma) {
                return redirect()->back()->withInput()->with('error', 'Data riwayat pendidikan mahasiswa tidak ditemukan!');
            }

            // 1. Re-insert Data Kandidat (Capresma & Cawapresma)
            PresmaKandidat::where('no_urut', $no_urut)->delete();

            PresmaKandidat::create([
                'no_urut'                 => $request->no_urut,
                'id_registrasi_mahasiswa' => $capresma->id_registrasi_mahasiswa,
                'nim'                     => $capresma->nim,
                'nama_mahasiswa'          => $capresma->nama_mahasiswa,
                'posisi'                  => 'capresma',
            ]);

            PresmaKandidat::create([
                'no_urut'                 => $request->no_urut,
                'id_registrasi_mahasiswa' => $cawapresma->id_registrasi_mahasiswa,
                'nim'                     => $cawapresma->nim,
                'nama_mahasiswa'          => $cawapresma->nama_mahasiswa,
                'posisi'                  => 'cawapresma',
            ]);

            // 2. Update Visi & Misi
            PresmaDataDukung::updateOrCreate(
                ['no_urut' => $no_urut, 'kategori' => 'visi'],
                ['deskripsi' => $request->visi, 'no_urut' => $request->no_urut]
            );

            PresmaDataDukung::updateOrCreate(
                ['no_urut' => $no_urut, 'kategori' => 'misi'],
                ['deskripsi' => $request->misi, 'no_urut' => $request->no_urut]
            );

            // 3. Update Link Video
            if ($request->filled('video')) {
                PresmaDataDukung::updateOrCreate(
                    ['no_urut' => $no_urut, 'kategori' => 'video'],
                    ['deskripsi' => $request->video, 'no_urut' => $request->no_urut]
                );
            } else {
                PresmaDataDukung::where('no_urut', $no_urut)->where('kategori', 'video')->delete();
            }

            // 4. Update Foto Paslon (jika upload baru)
            if ($request->hasFile('foto')) {
                $fotoLama = PresmaDataDukung::where('no_urut', $no_urut)->where('kategori', 'foto')->first();

                if ($fotoLama && Storage::disk('public')->exists($fotoLama->deskripsi)) {
                    Storage::disk('public')->delete($fotoLama->deskripsi);
                }

                $fotoPath = $request->file('foto')->store('kandidat/foto', 'public');

                PresmaDataDukung::updateOrCreate(
                    ['no_urut' => $no_urut, 'kategori' => 'foto'],
                    ['deskripsi' => $fotoPath, 'no_urut' => $request->no_urut]
                );
            }

            // 5. Update Berkas Lampiran (jika upload baru)
            if ($request->hasFile('berkas_dukung')) {
                $berkasLama = PresmaDataDukung::where('no_urut', $no_urut)->where('kategori', 'berkas')->first();

                if ($berkasLama && Storage::disk('public')->exists($berkasLama->deskripsi)) {
                    Storage::disk('public')->delete($berkasLama->deskripsi);
                }

                $berkasPath = $request->file('berkas_dukung')->store('kandidat/berkas', 'public');

                PresmaDataDukung::updateOrCreate(
                    ['no_urut' => $no_urut, 'kategori' => 'berkas'],
                    ['deskripsi' => $berkasPath, 'no_urut' => $request->no_urut]
                );
            }

            // Jika nomor urut berubah, perbarui sisa record data dukung
            if ($no_urut != $request->no_urut) {
                PresmaDataDukung::where('no_urut', $no_urut)
                    ->update(['no_urut' => $request->no_urut]);
            }

            DB::commit();

            return redirect()
                ->route('ditmawa.presiden-mahasiswa.kandidat.index')
                ->with('success', 'Data kandidat berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($no_urut)
    {
        $semester_aktif = SemesterAktif::first()->id_semester;

        // 1. Cek apakah kandidat no_urut ini sudah memiliki suara pada semester aktif
        $hasVotes = PresmaVote::where('no_urut', $no_urut)
            ->where('id_semester', $semester_aktif)
            ->exists();

        if ($hasVotes) {
            return redirect()
                ->back()
                ->with('error', 'Kandidat Paslon No. Urut ' . $no_urut . ' tidak dapat dihapus karena sudah memiliki suara masuk di semester ini!');
        }

        DB::beginTransaction();
        try {
            // 2. Hapus file foto & berkas di storage via Model Eloquent
            $files = PresmaDataDukung::where('no_urut', $no_urut)
                ->whereIn('kategori', ['foto', 'berkas'])
                ->pluck('deskripsi');

            foreach ($files as $filePath) {
                if ($filePath && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // 3. Hapus data dari presma_data_dukungs & presma_kandidats
            PresmaDataDukung::where('no_urut', $no_urut)->delete();
            PresmaKandidat::where('no_urut', $no_urut)->delete();

            DB::commit();

            return redirect()
                ->route('ditmawa.presiden-mahasiswa.kandidat.index')
                ->with('success', 'Data kandidat berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus data kandidat: ' . $e->getMessage());
        }
    }

    public function hasilVote()
    {
        $semester_aktif = SemesterAktif::first()->id_semester;

        // 1. Hitung total suara masuk & suara per paslon langsung di SQL
        $totalVotes = PresmaVote::where('id_semester', $semester_aktif)->count();

        $votesByNoUrut = PresmaVote::where('id_semester', $semester_aktif)
            ->select('no_urut', DB::raw('COUNT(*) as total'))
            ->groupBy('no_urut')
            ->pluck('total', 'no_urut');

        // 2. Ambil Kandidat beserta Eager Load Data Dukung (visi, misi, foto, dll)
        $kandidatsRaw = PresmaKandidat::with('dataDukung')->get()->groupBy('no_urut');

        $dataPaslon = [];
        foreach ($kandidatsRaw as $noUrut => $paslon) {
            $capresma   = $paslon->firstWhere('posisi', 'capresma');
            $cawapresma = $paslon->firstWhere('posisi', 'cawapresma');

            $firstKandidat = $paslon->first();
            $dataDukungMap = $firstKandidat ? $firstKandidat->dataDukung->pluck('deskripsi', 'kategori') : collect();

            $jumlahSuara = (int) ($votesByNoUrut[$noUrut] ?? 0);
            $persentase  = $totalVotes > 0 ? round(($jumlahSuara / $totalVotes) * 100, 2) : 0;

            $dataPaslon[] = (object) [
                'no_urut'      => $noUrut,
                'capresma'     => $capresma,
                'cawapresma'   => $cawapresma,
                'foto'         => $dataDukungMap['foto'] ?? null,
                'visi'         => $dataDukungMap['visi'] ?? '-',
                'misi'         => $dataDukungMap['misi'] ?? '-',
                'jumlah_suara' => $jumlahSuara,
                'persentase'   => $persentase,
            ];
        }
        $kandidat = collect($dataPaslon)->sortBy('no_urut');

        // 3. Rekap Per Fakultas diurutkan berdasarkan fakultas_id (ASC) langsung dari SQL
        $votesFakultasRaw = DB::table('presma_votes as pv')
            ->join('riwayat_pendidikans as rp', 'pv.id_registrasi_mahasiswa', '=', 'rp.id_registrasi_mahasiswa')
            ->join('program_studis as ps', 'rp.id_prodi', '=', 'ps.id_prodi')
            ->leftJoin('fakultas as f', 'ps.fakultas_id', '=', 'f.id')
            ->where('pv.id_semester', $semester_aktif)
            ->select(
                'ps.fakultas_id',
                DB::raw("COALESCE(f.nama_fakultas, 'Fakultas Lainnya') as nama_fakultas"),
                'pv.no_urut',
                DB::raw('COUNT(*) as total_suara_paslon')
            )
            ->groupBy('ps.fakultas_id', 'nama_fakultas', 'pv.no_urut')
            ->orderBy('ps.fakultas_id', 'asc')
            ->orderBy('pv.no_urut', 'asc')
            ->get();

        $rekapFakultas = $votesFakultasRaw->groupBy('nama_fakultas');

        $totalSuaraPerFakultas = $rekapFakultas->map(function ($items) {
            return $items->sum('total_suara_paslon');
        })->toArray();

        // 4. Statistik Partisipasi & Hak Suara (DPT) S1 & D3 Per Fakultas (Hemat Memori & Urut fakultas_id)
        $totalHakSuaraPerFakultas = DB::table('riwayat_pendidikans as rp')
            ->join('program_studis as ps', 'rp.id_prodi', '=', 'ps.id_prodi')
            ->leftJoin('fakultas as f', 'ps.fakultas_id', '=', 'f.id')
            ->whereNull('rp.id_jenis_keluar')
            ->whereIn('ps.nama_jenjang_pendidikan', ['S1', 'D3'])
            ->select(
                'ps.fakultas_id',
                DB::raw("COALESCE(f.nama_fakultas, 'Fakultas Lainnya') as nama_fakultas"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('ps.fakultas_id', 'nama_fakultas')
            ->orderBy('ps.fakultas_id', 'asc')
            ->pluck('total', 'nama_fakultas');

        $totalMahasiswa        = $totalHakSuaraPerFakultas->sum();
        $belumMemilih          = max(0, $totalMahasiswa - $totalVotes);
        $persentasePartisipasi = $totalMahasiswa > 0 ? round(($totalVotes / $totalMahasiswa) * 100, 2) : 0;

        return view('ditmawa.presiden-mahasiswa.hasil-vote', [
            'kandidat'                 => $kandidat,
            'rekapFakultas'            => $rekapFakultas,
            'totalSuaraPerFakultas'    => $totalSuaraPerFakultas,
            'totalHakSuaraPerFakultas' => $totalHakSuaraPerFakultas,
            'totalVotes'               => $totalVotes,
            'totalMahasiswa'           => $totalMahasiswa,
            'belumMemilih'             => $belumMemilih,
            'persentasePartisipasi'    => $persentasePartisipasi,
            'idSemesterAktif'          => $semester_aktif,
        ]);
    }

    public function exportHasilVote()
    {
        $semester_aktif = SemesterAktif::first()->id_semester;

        // 1. Hitung total suara masuk & suara per paslon langsung di SQL
        $totalVotes = PresmaVote::where('id_semester', $semester_aktif)->count();

        $votesByNoUrut = PresmaVote::where('id_semester', $semester_aktif)
            ->select('no_urut', DB::raw('COUNT(*) as total'))
            ->groupBy('no_urut')
            ->pluck('total', 'no_urut');

        // 2. Data Kandidat
        $kandidatsRaw = PresmaKandidat::with('dataDukung')->get()->groupBy('no_urut');

        $kandidat = collect();
        foreach ($kandidatsRaw as $noUrut => $paslon) {
            $capresma    = $paslon->firstWhere('posisi', 'capresma');
            $cawapresma  = $paslon->firstWhere('posisi', 'cawapresma');
            $jumlahSuara = (int) ($votesByNoUrut[$noUrut] ?? 0);
            $persentase  = $totalVotes > 0 ? round(($jumlahSuara / $totalVotes) * 100, 2) : 0;

            $kandidat->push((object) [
                'no_urut'      => $noUrut,
                'capresma'     => $capresma,
                'cawapresma'   => $cawapresma,
                'jumlah_suara' => $jumlahSuara,
                'persentase'   => $persentase,
            ]);
        }
        $kandidat = $kandidat->sortBy('no_urut');

        // 3. Rekap suara per fakultas & paslon (urut berdasarkan fakultas_id)
        $votesFakultasRaw = DB::table('presma_votes as pv')
            ->join('riwayat_pendidikans as rp', 'pv.id_registrasi_mahasiswa', '=', 'rp.id_registrasi_mahasiswa')
            ->join('program_studis as ps', 'rp.id_prodi', '=', 'ps.id_prodi')
            ->leftJoin('fakultas as f', 'ps.fakultas_id', '=', 'f.id')
            ->where('pv.id_semester', $semester_aktif)
            ->select(
                'ps.fakultas_id',
                DB::raw("COALESCE(f.nama_fakultas, 'Fakultas Lainnya') as nama_fakultas"),
                'pv.no_urut',
                DB::raw('COUNT(*) as total_suara_paslon')
            )
            ->groupBy('ps.fakultas_id', 'nama_fakultas', 'pv.no_urut')
            ->orderBy('ps.fakultas_id', 'asc')
            ->orderBy('pv.no_urut', 'asc')
            ->get();

        $votesByFakultas = $votesFakultasRaw->groupBy('nama_fakultas');

        // 4. Hitung hak suara (DPT) S1 & D3 per fakultas langsung di SQL (urut berdasarkan fakultas_id)
        $totalHakSuaraPerFakultas = DB::table('riwayat_pendidikans as rp')
            ->join('program_studis as ps', 'rp.id_prodi', '=', 'ps.id_prodi')
            ->leftJoin('fakultas as f', 'ps.fakultas_id', '=', 'f.id')
            ->whereNull('rp.id_jenis_keluar')
            ->whereIn('ps.nama_jenjang_pendidikan', ['S1', 'D3'])
            ->select(
                'ps.fakultas_id',
                DB::raw("COALESCE(f.nama_fakultas, 'Fakultas Lainnya') as nama_fakultas"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('ps.fakultas_id', 'nama_fakultas')
            ->orderBy('ps.fakultas_id', 'asc')
            ->pluck('total', 'nama_fakultas');

        $totalMahasiswa        = $totalHakSuaraPerFakultas->sum();
        $belumMemilih          = max(0, $totalMahasiswa - $totalVotes);
        $persentasePartisipasi = $totalMahasiswa > 0 ? round(($totalVotes / $totalMahasiswa) * 100, 2) : 0;

        $fileName = 'Rekapitulasi_Suara_Presma_' . $semester_aktif . '_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use (
            $semester_aktif,
            $totalMahasiswa,
            $totalVotes,
            $belumMemilih,
            $persentasePartisipasi,
            $kandidat,
            $votesByFakultas,
            $totalHakSuaraPerFakultas
        ) {
            $file = fopen('php://output', 'w');

            // BOM UTF-8 agar karakter & kolom terbaca rapi di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // 1. Ringkasan Umum
            fputcsv($file, ['REKAPITULASI HASIL PEMILIHAN KETUA & WAKIL KETUA BEM']);
            fputcsv($file, ['Semester Aktif', $semester_aktif]);
            fputcsv($file, ['Waktu Export', now()->format('d-m-Y H:i:s')]);
            fputcsv($file, []);

            fputcsv($file, ['RINGKASAN STATISTIK']);
            fputcsv($file, ['Jumlah Hak Suara (DPT)', $totalMahasiswa]);
            fputcsv($file, ['Total Suara Masuk', $totalVotes]);
            fputcsv($file, ['Belum Menggunakan Hak', $belumMemilih]);
            fputcsv($file, ['Tingkat Partisipasi (%)', $persentasePartisipasi . '%']);
            fputcsv($file, []);

            // 2. Perolehan Suara Per Paslon
            fputcsv($file, ['PEROLEHAN SUARA PER PASLON']);
            fputcsv($file, ['No. Urut', 'Nama Calon Ketua BEM', 'NIM', 'Nama Calon Wakil Ketua BEM', 'NIM', 'Jumlah Suara', 'Persentase (%)']);
            foreach ($kandidat as $p) {
                $nimCapresma   = optional($p->capresma)->nim;
                $nimCawapresma = optional($p->cawapresma)->nim;

                fputcsv($file, [
                    $p->no_urut,
                    optional($p->capresma)->nama_mahasiswa ?? '-',
                    $nimCapresma ? '="' . $nimCapresma . '"' : '-',
                    optional($p->cawapresma)->nama_mahasiswa ?? '-',
                    $nimCawapresma ? '="' . $nimCawapresma . '"' : '-',
                    $p->jumlah_suara,
                    $p->persentase . '%',
                ]);
            }
            fputcsv($file, []);

            // 3. Rekapitulasi Per Fakultas (diurutkan berdasarkan fakultas_id)
            fputcsv($file, ['REKAPITULASI PEROLEHAN SUARA PER FAKULTAS']);
            $headerFakultas = ['No', 'Nama Fakultas', 'Jumlah Hak Suara (DPT)'];
            foreach ($kandidat as $p) {
                $headerFakultas[] = 'Paslon No. ' . $p->no_urut;
            }
            $headerFakultas[] = 'Total Suara Masuk';
            $headerFakultas[] = 'Partisipasi (%)';
            fputcsv($file, $headerFakultas);

            $no = 1;
            foreach ($votesByFakultas as $namaFakultas => $fakultasVotes) {
                $hakSuara = $totalHakSuaraPerFakultas[$namaFakultas] ?? 0;
                $totalFakultas = $fakultasVotes->sum('total_suara_paslon');
                $persenPartisipasiFak = $hakSuara > 0 ? round(($totalFakultas / $hakSuara) * 100, 1) : 0;

                $row = [$no++, $namaFakultas, $hakSuara];
                foreach ($kandidat as $p) {
                    $votePaslon = $fakultasVotes->firstWhere('no_urut', $p->no_urut);
                    $row[] = $votePaslon ? $votePaslon->total_suara_paslon : 0;
                }
                $row[] = $totalFakultas;
                $row[] = $persenPartisipasiFak . '%';

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}