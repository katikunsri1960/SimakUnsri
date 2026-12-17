@extends('layouts.mahasiswa')
@section('title')
Pelaporan Organisasi Mahasiswa
@endsection

@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Pelaporan Organisasi Mahasiswa</h3>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item" aria-current="page">Prestasi & Organisasi</li>
                        <li class="breadcrumb-item active" aria-current="page">Organisasi Mahasiswa</li>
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
                <div class="box-header with-border d-flex justify-content-between align-items-center">
                    <h4 class="box-title">Riwayat Keaktifan Organisasi Mahasiswa</h4>
                    <a href="{{ route('mahasiswa.organisasi.tambah') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i> Tambah Organisasi
                    </a>
                </div>
                <div class="box-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="tabel-organisasi" class="table table-bordered table-hover table-sm w-p100">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama Organisasi</th>
                                    <th>Jenis & Tingkat</th>
                                    <th>Jabatan</th>
                                    <th class="text-center">Tahun / Periode</th>
                                    <th class="text-center">File SK</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">PD Unsri</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $index => $item)
                                <tr>
                                    <td class="text-center align-middle">{{ $index + 1 }}</td>
                                    <td class="align-middle">
                                        <strong>{{ $item->nama_organisasi }}</strong><br>
                                        <small class="text-muted">No. SK: {{ $item->nomor_sk ?? '-' }}</small>
                                    </td>
                                    <td class="align-middle">
                                        {{ $item->jenis_organisasi }}<br>
                                        <span class="badge bg-info">{{ $item->tingkat_organisasi }}</span>
                                    </td>
                                    <td class="align-middle">{{ $item->jabatan }}</td>
                                    <td class="text-center align-middle">
                                        <strong>{{ $item->tahun_kepengurusan }}</strong><br>
                                        <small class="text-muted">
                                            {{ optional($item->tanggal_mulai)->format('d/m/Y') }} -
                                            {{ $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : 'Sekarang' }}
                                        </small>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($item->file_sk)
                                            <a href="{{ asset('storage/' . $item->file_sk) }}" target="_blank" class="btn btn-xs btn-outline-primary">
                                                <i class="fa fa-file-pdf-o"></i> Lihat SK
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @switch($item->approved)
                                            @case(0)
                                                <span class="badge bg-warning text-dark">Belum Disetujui</span>
                                                @break
                                            @case(1)
                                                <span class="badge bg-info">Approved Prodi</span>
                                                @break
                                            @case(2)
                                                <span class="badge bg-primary">Approved Fakultas</span>
                                                @break
                                            @case(3)
                                                <span class="badge bg-success">Approved Ditmawa / Selesai</span>
                                                @break
                                            @case(97)
                                                <span class="badge bg-danger">Decline Prodi</span>
                                                @break
                                            @case(98)
                                                <span class="badge bg-danger">Decline Fakultas</span>
                                                @break
                                            @case(99)
                                                <span class="badge bg-danger">Decline Ditmawa</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">Status Tidak Diketahui</span>
                                        @endswitch

                                        @if(in_array($item->approved, [97, 98, 99]) && $item->alasan_penolakan)
                                            <br><small class="text-danger">{{ $item->alasan_penolakan }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($item->is_sync_pdunsri)
                                            <span class="badge bg-success"><i class="fa fa-check"></i> Tersinkron</span><br>
                                            <small class="text-muted">{{ optional($item->synced_at)->format('d/m/Y H:i') }}</small>
                                        @else
                                            <span class="badge bg-secondary">Belum Sync</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if(in_array($item->approved, [0, 97, 98, 99]))
                                            <a href="{{ route('mahasiswa.organisasi.edit', $item->id) }}" class="btn btn-xs btn-warning" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('mahasiswa.organisasi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data organisasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
<script src="{{ asset('assets/vendor_components/datatable/datatables.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#tabel-organisasi').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true
        });
    });
</script>
@endpush