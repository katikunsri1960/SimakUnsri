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
                            <h2>Tata TertibPemilihan Presiden & Wakil Presiden Mahasiswa</h2>
                            <p class="text-muted mb-0">Berikut adalah tata tertib yang harus dipatuhi selama proses pemilihan Presiden dan Wakil Presiden Mahasiswa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tata Tertib --}}

    <div class="box box-outline-success bs-3 border-success">
        <div class="box-header with-border d-flex justify-content-between mx-20">
            <div class="d-flex justify-content-start">
                <h4 class="text-primary mb-0"><i class="fa fa-university"></i> 
                    TATA TERTIB PEMILIHAN PRESIDEN DAN WAKIL PRESIDEN MAHASISWA
                </h4>
            </div>                  
        </div>
        <div class="box box-body mb-0">
            <div class="row mx-20">
                <div class="table-responsive
                {{-- d-flex justify-content-between --}}
                ">
                    <table class="table table-striped">
                        <ol class="lh-lg fs-15 ps-4">
                        <li>Pemilih adalah mahasiswa strata 1 (S1) dan diploma III (D3) Kampus Indralaya atau Palembang;</li>
                        <li>Pemilih harus merupakan seorang mahasiswa dengan status aktif dalam kegiatan akademik dan terdaftar di PDDikti;</li>
                        <li>Pemilih hanya diperbolehkan memilih sebanyak 1 (satu) kali;</li>
                        <li>Pemilihan hanya diikuti oleh satu pasangan calon, dan pemilih dapat memilih pasangan calon tersebut atau memilih &ldquo;Tidak Memilih&rdquo;; jumlah pemilih yang memilih dan jumlah pemilih yang memilih &ldquo;Tidak Memilih&rdquo; dicatat dan dihitung;</li>
                        <li>Pemilih tidak diperbolehkan mewakilkan proses pemilihan secara online kepada pihak manapun;</li>
                        <li>Pemilih harus melakukan login terlebih dahulu sebelum dapat melakukan pemilihan kepada pasangan calon Ketua dan Wakil Ketua;</li>
                        <li>Login yang dilakukan pemilih menggunakan akun Sistem Informasi Akademik (SIMAK) masing-masing;</li>
                        <li>Proses rekapitulasi hasil pemilihan dilakukan secara elektoral pada setiap Fakultas;</li>
                        <li>Pemilihan dilaksanakan pada tanggal dan jam yang ditetapkan oleh Wakil Rektor atas usulan Panitia Pemilihan; dan</li>
                        <li>Pemilihan dianggap sah apabila memenuhi ketentuan Pasal 10 ayat (3), ayat (4), dan ayat (5) Peraturan Rektor Universitas Sriwijaya Nomor 21 Tahun 2025.</li>
                    </ol>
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