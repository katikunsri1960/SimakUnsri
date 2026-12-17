<?php

namespace App\Http\Controllers\Mahasiswa\Pelaporan;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa\OrganisasiMahasiswa;
use App\Models\Mahasiswa\RiwayatPendidikan;
use App\Services\PdUnsri\PdUnsriAPI;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganisasiMahasiswaController extends Controller
{
    public function index()
    {
        $nim = auth()->user()->username;
        $riwayat = RiwayatPendidikan::where('nim', $nim)->latest('id_periode_masuk')->first();

        $data = OrganisasiMahasiswa::where('nim', $nim)
            ->orderByDesc('tahun_kepengurusan')
            ->orderByDesc('created_at')
            ->get();

        return view('mahasiswa.organisasi.index', compact('data', 'riwayat'));
    }

    public function tambah()
    {
        $nim = auth()->user()->username;
        $riwayat = RiwayatPendidikan::where('nim', $nim)->latest('id_periode_masuk')->first();

        $tingkatList = OrganisasiMahasiswa::TINGKAT_LIST;
        $jenisList   = OrganisasiMahasiswa::JENIS_LIST;
        $jabatanList = OrganisasiMahasiswa::JABATAN_LIST;

        return view('mahasiswa.organisasi.create', compact('riwayat', 'tingkatList', 'jenisList', 'jabatanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_organisasi'    => 'required|string|max:255',
            'tingkat_organisasi' => ['required', Rule::in(OrganisasiMahasiswa::TINGKAT_LIST)],
            'jenis_organisasi'   => ['required', Rule::in(OrganisasiMahasiswa::JENIS_LIST)],
            'jabatan'            => ['required', Rule::in(OrganisasiMahasiswa::JABATAN_LIST)],
            'tahun_kepengurusan' => 'required|digits:4|integer|min:2015|max:' . (date('Y') + 1),
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'nullable|date|after_or_equal:tanggal_mulai',
            'nomor_sk'           => 'nullable|string|max:100',
            'file_sk'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $nim = auth()->user()->username;
        $riwayat = RiwayatPendidikan::where('nim', $nim)->latest('id_periode_masuk')->firstOrFail();

        $filePath = null;
        if ($request->hasFile('file_sk')) {
            $filePath = $request->file('file_sk')->store('organisasi-mahasiswa/' . $nim, 'public');
        }

        OrganisasiMahasiswa::create([
            'id_registrasi_mahasiswa' => $riwayat->id_registrasi_mahasiswa,
            'nim'                     => $riwayat->nim,
            'nama_mahasiswa'          => $riwayat->nama_mahasiswa,
            'id_prodi'                => $riwayat->id_prodi,
            'nama_organisasi'         => $request->nama_organisasi,
            'tingkat_organisasi'      => $request->tingkat_organisasi,
            'jenis_organisasi'        => $request->jenis_organisasi,
            'jabatan'                 => $request->jabatan,
            'tahun_kepengurusan'      => $request->tahun_kepengurusan,
            'tanggal_mulai'           => $request->tanggal_mulai,
            'tanggal_selesai'         => $request->tanggal_selesai,
            'nomor_sk'                => $request->nomor_sk,
            'file_sk'                 => $filePath,
            'approved'                => 0,
        ]);

        return redirect()->route('mahasiswa.organisasi.index')
            ->with('success', 'Laporan organisasi mahasiswa berhasil disimpan dan menunggu persetujuan.');
    }

    public function edit($id)
    {
        $nim = auth()->user()->username;
        $item = OrganisasiMahasiswa::where('nim', $nim)->findOrFail($id);

        if (!in_array($item->approved, [0, 97, 98, 99])) {
            return redirect()->route('mahasiswa.organisasi.index')
                ->with('error', 'Data yang sedang diproses atau sudah disetujui tidak dapat diubah.');
        }

        $tingkatList = OrganisasiMahasiswa::TINGKAT_LIST;
        $jenisList   = OrganisasiMahasiswa::JENIS_LIST;
        $jabatanList = OrganisasiMahasiswa::JABATAN_LIST;

        return view('mahasiswa..organisasi..edit', compact('item', 'tingkatList', 'jenisList', 'jabatanList'));
    }

    public function update(Request $request, $id)
    {
        $nim = auth()->user()->username;
        $item = OrganisasiMahasiswa::where('nim', $nim)->findOrFail($id);

        if (!in_array($item->approved, [0, 97, 98, 99])) {
            return redirect()->route('mahasiswa.organisasi.index')
                ->with('error', 'Data yang sedang diproses atau sudah disetujui tidak dapat diubah.');
        }

        $request->validate([
            'nama_organisasi'    => 'required|string|max:255',
            'tingkat_organisasi' => ['required', Rule::in(OrganisasiMahasiswa::TINGKAT_LIST)],
            'jenis_organisasi'   => ['required', Rule::in(OrganisasiMahasiswa::JENIS_LIST)],
            'jabatan'            => ['required', Rule::in(OrganisasiMahasiswa::JABATAN_LIST)],
            'tahun_kepengurusan' => 'required|digits:4|integer|min:2015|max:' . (date('Y') + 1),
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'nullable|date|after_or_equal:tanggal_mulai',
            'nomor_sk'           => 'nullable|string|max:100',
            'file_sk'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = $item->file_sk;
        if ($request->hasFile('file_sk')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file_sk')->store('organisasi-mahasiswa/' . $nim, 'public');
        }

        $item->update([
            'nama_organisasi'    => $request->nama_organisasi,
            'tingkat_organisasi' => $request->tingkat_organisasi,
            'jenis_organisasi'   => $request->jenis_organisasi,
            'jabatan'            => $request->jabatan,
            'tahun_kepengurusan' => $request->tahun_kepengurusan,
            'tanggal_mulai'      => $request->tanggal_mulai,
            'tanggal_selesai'    => $request->tanggal_selesai,
            'nomor_sk'           => $request->nomor_sk,
            'file_sk'            => $filePath,
            'approved'           => 0, // Reset ke Belum Disetujui saat diajukan ulang
            'alasan_penolakan'   => null,
        ]);

        return redirect()->route('mahasiswa.organisasi.index')
            ->with('success', 'Data organisasi mahasiswa berhasil diperbarui dan diajukan ulang.');
    }

    public function destroy($id)
    {
        $nim = auth()->user()->username;
        $item = OrganisasiMahasiswa::where('nim', $nim)->findOrFail($id);

        if (!in_array($item->approved, [0, 97, 98, 99])) {
            return back()->with('error', 'Data yang sedang diproses atau sudah disetujui tidak dapat dihapus.');
        }

        if ($item->file_sk && Storage::disk('public')->exists($item->file_sk)) {
            Storage::disk('public')->delete($item->file_sk);
        }

        $item->delete();

        return back()->with('success', 'Data organisasi berhasil dihapus.');
    }

    /**
     * Push data organisasi ke PD Unsri saja (tanpa Feeder / Simkatmawa)
     */
    public function syncPdUnsri($id, PdUnsriAPI $api)
    {
        $item = OrganisasiMahasiswa::findOrFail($id);

        if ($item->approved !== 3) {
            return back()->with('error', 'Data harus berstatus Approved Ditmawa sebelum dikirim ke PD Unsri.');
        }

        try {
            $payload = [
                'id_registrasi_mahasiswa' => $item->id_registrasi_mahasiswa,
                'nim'                     => $item->nim,
                'nama_mahasiswa'          => $item->nama_mahasiswa,
                'id_prodi'                => $item->id_prodi,
                'nama_organisasi'         => $item->nama_organisasi,
                'tingkat_organisasi'      => $item->tingkat_organisasi,
                'jenis_organisasi'        => $item->jenis_organisasi,
                'jabatan'                 => $item->jabatan,
                'tahun_kepengurusan'      => $item->tahun_kepengurusan,
                'tanggal_mulai'           => optional($item->tanggal_mulai)->format('Y-m-d'),
                'tanggal_selesai'         => optional($item->tanggal_selesai)->format('Y-m-d'),
                'nomor_sk'                => $item->nomor_sk,
                'file_url'                => $item->file_sk ? asset('storage/' . $item->file_sk) : null,
            ];

            $response = $api->postOrganisasiMahasiswa($payload);

            if ($response && ($response['status'] ?? false)) {
                $item->update([
                    'is_sync_pdunsri' => true,
                    'id_pdunsri'      => $response['data']['id'] ?? null,
                    'synced_at'       => now(),
                ]);

                return back()->with('success', 'Berhasil sinkronisasi data organisasi ke PD Unsri.');
            }

            return back()->with('error', 'PD Unsri menolak permintaan: ' . ($response['message'] ?? 'Respon tidak valid'));
        } catch (\Throwable $e) {
            Log::error('Gagal push Organisasi Mahasiswa ke PD Unsri: ' . $e->getMessage());
            return back()->with('error', 'Gagal terhubung ke PD Unsri: ' . $e->getMessage());
        }
    }
}