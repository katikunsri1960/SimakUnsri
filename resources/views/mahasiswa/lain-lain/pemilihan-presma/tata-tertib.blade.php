@extends('layouts.mahasiswa')
@section('title')
Tata Tertib Pemira
@endsection

@section('content')
@include('swal')

<section class="content">
    {{-- Banner Header --}}
    <div class="row align-items-end mb-3">
        <div class="col-xl-12 col-12">
            <div class="box bg-primary-light pull-up">
                <div class="box-body p-xl-0">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-3 text-center">
                            <img src="{{ asset('images/images/svg-icon/color-svg/custom-14.svg') }}" alt="E-Voting" style="max-height: 120px;">
                        </div>
                        <div class="col-12 col-lg-9 p-4">
                            <h2 class="fw-bold">Tata Tertib Pemilihan Ketua & Wakil Ketua BEM 2027</h2>
                            <p class="text-muted mb-3">Berikut adalah tata tertib yang harus dipatuhi selama proses pemilihan Ketua dan Wakil Ketua Badan Eksekutif Mahasiswa.</p>
                            
                            {{-- Highlight Tanggal di Banner --}}
                            <div class="d-inline-flex align-items-center bg-danger text-white rounded-3 px-4 py-2 shadow-sm">
                                <i class="fa fa-calendar fa-2x me-3"></i>
                                <div>
                                    <div class="text-uppercase small opacity-75 lh-1 mb-1">Tanggal Pelaksanaan</div>
                                    <div class="fs-5 fw-bold lh-1">Rabu, 23 Desember 2026</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tata Tertib --}}
    <div class="box box-outline-success bs-3 border-success">
        <div class="box-header with-border d-flex justify-content-between align-items-center mx-20 flex-wrap gap-2">
            <div class="d-flex justify-content-start">
                <h4 class="text-primary mb-0 fw-bold">
                    <i class="fa fa-university me-1"></i>
                    TATA TERTIB PEMILIHAN KETUA DAN WAKIL KETUA BEM 2027
                </h4>
            </div>
        </div>

        <div class="box-body mb-0">
            <div class="row mx-20">
                {{-- Alert Tanggal Mencolok di Atas Tabel --}}
                <div class="alert bg-warning text-dark border border-warning d-flex align-items-center justify-content-center text-center py-3 mb-4 rounded-3 shadow-sm" role="alert">
                    <i class="fa fa-calendar-check-o fa-lg me-2"></i>
                    <span class="fs-5 fw-bold">
                        PELAKSANAAN PEMILIHAN: RABU, 23 DESEMBER 2026
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover align-middle mb-0">
                        <tbody>
                            <tr>
                                <td class="text-center fw-bold" style="width: 50px;">1.</td>
                                <td>Pemilih adalah mahasiswa strata 1 (S1) dan diploma III (D3) Kampus Indralaya atau Palembang;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">2.</td>
                                <td>Pemilih harus merupakan seorang mahasiswa dengan status aktif dalam kegiatan akademik dan terdaftar di PDDikti;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">3.</td>
                                <td>Pemilih hanya diperbolehkan memilih sebanyak 1 (satu) kali;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">4.</td>
                                <td>Pemilihan hanya diikuti oleh satu pasangan calon, dan pemilih dapat memilih pasangan calon tersebut atau memilih &ldquo;kotak kosong&rdquo;; jumlah pemilih yang memilih pasangan calon dan jumlah pemilih yang memilih &ldquo;kotak kosong&rdquo; dicatat dan dihitung;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">5.</td>
                                <td>Pemilih tidak diperbolehkan mewakilkan proses pemilihan secara online kepada pihak manapun;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">6.</td>
                                <td>Pemilih harus melakukan login terlebih dahulu sebelum dapat melakukan pemilihan kepada pasangan calon Ketua dan Wakil Ketua;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">7.</td>
                                <td>Login yang dilakukan pemilih menggunakan akun Sistem Informasi Akademik (SIMAK) masing-masing;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">8.</td>
                                <td>Proses rekapitulasi hasil pemilihan dilakukan secara elektoral pada setiap Fakultas;</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">9.</td>
                                <td>Pemilihan dilaksanakan pada tanggal dan jam yang ditetapkan oleh Wakil Rektor atas usulan Panitia Pemilihan; dan</td>
                            </tr>
                            <tr>
                                <td class="text-center fw-bold">10.</td>
                                <td>Pemilihan dianggap sah apabila memenuhi ketentuan Pasal 10 ayat (3), ayat (4), dan ayat (5) Peraturan Rektor Universitas Sriwijaya Nomor 21 Tahun 2025.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="my-4">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="setujuTataTertib">
                    <label class="form-check-label fw-semibold" for="setujuTataTertib">
                        Saya telah membaca, memahami, dan bersedia mematuhi seluruh Tata Tertib Pemilihan di atas.
                    </label>
                </div>
            </div>
        </div>

        <div class="box-footer d-flex justify-content-between align-items-center">
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('mahasiswa.lain-lain.presiden-mahasiswa.index') }}"
               id="btnLanjutPemira"
               class="btn btn-primary disabled"
               aria-disabled="true">
                Lanjut ke Pemilihan <i class="fa fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
    document.getElementById('setujuTataTertib').addEventListener('change', function () {
        const btn = document.getElementById('btnLanjutPemira');
        if (this.checked) {
            btn.classList.remove('disabled');
            btn.removeAttribute('aria-disabled');
        } else {
            btn.classList.add('disabled');
            btn.setAttribute('aria-disabled', 'true');
        }
    });
</script>
@endpush