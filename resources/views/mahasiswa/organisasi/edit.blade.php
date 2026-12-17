@extends('layouts.mahasiswa')
@section('title')
Edit Organisasi Mahasiswa
@endsection

@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Edit Data Organisasi Mahasiswa</h3>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.organisasi.index') }}">Organisasi Mahasiswa</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="box box-outline-success bs-3 border-success">
                <div class="box-header with-border">
                    <h4 class="box-title">Perbarui Laporan Organisasi</h4>
                </div>
                <form action="{{ route('mahasiswa.organisasi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="box-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(in_array($item->approved, [97, 98, 99]) && $item->alasan_penolakan)
                            <div class="alert alert-warning">
                                <strong>Catatan Penolakan Sebelumnya:</strong> {{ $item->alasan_penolakan }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Organisasi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_organisasi" class="form-control" value="{{ old('nama_organisasi', $item->nama_organisasi) }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jenis Organisasi <span class="text-danger">*</span></label>
                                <select name="jenis_organisasi" class="form-select" required>
                                    @foreach($jenisList as $jenis)
                                        <option value="{{ $jenis }}" {{ old('jenis_organisasi', $item->jenis_organisasi) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tingkat Organisasi <span class="text-danger">*</span></label>
                                <select name="tingkat_organisasi" class="form-select" required>
                                    @foreach($tingkatList as $tingkat)
                                        <option value="{{ $tingkat }}" {{ old('tingkat_organisasi', $item->tingkat_organisasi) == $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                                <select name="jabatan" class="form-select" required>
                                    @foreach($jabatanList as $jabatan)
                                        <option value="{{ $jabatan }}" {{ old('jabatan', $item->jabatan) == $jabatan ? 'selected' : '' }}>{{ $jabatan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Tahun Kepengurusan <span class="text-danger">*</span></label>
                                <input type="number" name="tahun_kepengurusan" class="form-control" value="{{ old('tahun_kepengurusan', $item->tahun_kepengurusan) }}" min="2015" max="{{ date('Y') + 1 }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', optional($item->tanggal_mulai)->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', optional($item->tanggal_selesai)->format('Y-m-d')) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor SK / Sertifikat Kepengurusan</label>
                                <input type="text" name="nomor_sk" class="form-control" value="{{ old('nomor_sk', $item->nomor_sk) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ganti File SK / Sertifikat (Kosongkan jika tidak diubah)</label>
                                <input type="file" name="file_sk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                @if($item->file_sk)
                                    <small class="d-block mt-1">
                                        File saat ini: <a href="{{ asset('storage/' . $item->file_sk) }}" target="_blank">Lihat SK</a>
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="box-footer text-end">
                        <a href="{{ route('mahasiswa.organisasi.index') }}" class="btn btn-secondary me-1">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection