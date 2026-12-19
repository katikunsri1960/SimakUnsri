<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar position-relative">
        <div class="multinav">
            <div class="multinav-scroll" style="height: 100%;">
                <!-- sidebar menu-->
                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">MENU UTAMA</li>
                    <li class="{{request()->routeIs('mahasiswa.dashboard') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.dashboard')}}">
                            <i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="{{request()->routeIs('mahasiswa.biodata') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.biodata')}}">
                            <i class="fa fa-id-badge"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Biodata</span>
                        </a>
                    </li>

                    <li class="{{request()->routeIs('mahasiswa.biaya-kuliah') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.biaya-kuliah')}}">
                            <i class="fa fa-money"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Biaya Kuliah</span>
                        </a>
                    </li>

                    <li class="header">PERKULIAHAN</li>
                    <li class="{{request()->routeIs('mahasiswa.krs.*') || request()->routeIs('mahasiswa.krs') ||
                                request()->routeIs('mahasiswa.perkuliahan.mbkm.*')
                    ? 'active menu-open' : ''}}">
                        <a href="{{route('mahasiswa.krs')}}">
                            <i class="fa fa-newspaper-o"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Kartu Rencana Studi</span>
                        </a>
                    </li>
                    {{--
                    <li class="{{request()->routeIs('mahasiswa.perkuliahan.nilai-perkuliahan') | request()->routeIs('mahasiswa.perkuliahan.nilai-perkuliahan.*') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.perkuliahan.devop')}}">
                            <i class="fa fa-line-chart"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Nilai Perkuliahan</span>
                        </a>
                    </li>
                    --}}

                    <li class="{{request()->routeIs('mahasiswa.perkuliahan.nilai-perkuliahan') | request()->routeIs('mahasiswa.perkuliahan.nilai-perkuliahan.*') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.perkuliahan.nilai-perkuliahan')}}">
                            <i class="fa fa-line-chart"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Nilai Perkuliahan</span>
                        </a>
                    </li>

                    <li class="{{request()->routeIs('mahasiswa.perkuliahan.nilai-usept') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.perkuliahan.nilai-usept')}}">
                            <i class="fa fa-chart-line"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Nilai USEPT</span>
                        </a>
                    </li>
                    
                    <!-- <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.index') | request()->routeIs('mahasiswa.kelulusan.yudisium.*') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.kelulusan.yudisium.index')}}">
                            <i class="fa fa-graduation-cap"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Yudisium</span>
                        </a>
                    </li> -->


                    <li class="header">KELULUSAN</li>
                    {{--<li class="{{request()->routeIs('mahasiswa.kelulusan.eligible.index') ? 'active' : ''}}">
                        <a href="#">
                    {{--
                        <a href="{{route('mahasiswa.kelulusan.eligible.index')}}">
                        --}}
                            <i class="fa fa-line-chart"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Cek Eligible Kelulusan</span>
                        </a>
                    </li>--}}
                    <li class="treeview {{ request()->routeIs('mahasiswa.kelulusan.yudisium.*') ? 'active menu-open' : '' }}">
                        <a href="#">
                            <i class="fa fa-file-lines"></i>
                            
                            <span class="{{ request()->routeIs('mahasiswa.kelulusan.yudisium.*') ? 'text-white fw-bold' : '' }}">
                                Yudisium
                            </span>
                            
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.index') || request()->routeIs('mahasiswa.kelulusan.yudisium.transkrip') ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.kelulusan.yudisium.index')}}">
                                    <i class="icon-Commit"><span
                                        class="path1"></span><span class="path2"></span></i>
                                    Cek Eligible Yudisium</a>
                            </li>
                            <li class="header">TAHAP PENDAFTARAN :</li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.data-induk') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    1. Data Induk Mhs
                                </a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.data-akademik') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    2. Data Akademik Mhs
                                </a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.data-tugas-akhir') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    3. Data Tugas Akhir
                                </a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.yudisium.resume.index') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    4. Finalisasi Data
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview {{ request()->routeIs('mahasiswa.kelulusan.wisuda.*') ? 'active menu-open' : '' }}">
                        <a href="#"
                        class="{{ request()->routeIs('mahasiswa.kelulusan.wisuda.*') ? 'active' : '' }}">
                        
                            <i class="fa fa-user-graduate"></i>

                            <span class="{{ request()->routeIs('mahasiswa.kelulusan.wisuda.*') ? 'text-white fw-bold' : '' }}">
                                Wisuda
                            </span>

                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.wisuda.index') || request()->routeIs('mahasiswa.kelulusan.wisuda.transkrip') ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.kelulusan.wisuda.index')}}">
                                    <i class="icon-Commit"><span
                                        class="path1"></span><span class="path2"></span></i>
                                    Pendaftaran</a>
                            </li>
                            <li class="header">TAHAP PENDAFTARAN :</li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.wisuda.data-wisuda') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    1. Data Wisuda
                                </a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.wisuda.data-skpi') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    2. Data SKPI
                                </a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.kelulusan.wisuda.resume.index') ? 'active' : ''}}">
                                <a href="#"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                    3. Finalisasi Data
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    
                    <li class="header">BIMBINGAN</li>
                    <li class="{{request()->routeIs('mahasiswa.bimbingan.bimbingan-tugas-akhir') | request()->routeIs('mahasiswa.bimbingan.bimbingan-tugas-akhir.asistensi') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.bimbingan.bimbingan-tugas-akhir')}}">
                            <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                            <span>Bimbingan Tugas Akhir</span>
                        </a>
                    </li>

                    <li class="header">PRESTASI</li>
                    {{--<li class="{{request()->routeIs('mahasiswa.prestasi.index') || request()->routeIs('mahasiswa.prestasi.tambah') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.prestasi.index')}}">
                            <i class="fa fa-trophy"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pelaporan Prestasi</span>
                        </a>
                    </li>--}}
                    <li class="{{request()->routeIs('mahasiswa.prestasi-skpi.index') || request()->routeIs('mahasiswa.prestasi-skpi.tambah') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.prestasi-skpi.index')}}">
                            <i class="fa fa-trophy"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pelaporan Prestasi</span>
                        </a>
                    </li>

                    <li class="treeview {{request()->routeIs('mahasiswa.prestasi-skpi.index') || request()->routeIs('mahasiswa.prestasi-skpi.*') ||
                                            request()->routeIs('mahasiswa.organisasi.index') || request()->routeIs('mahasiswa.organisasi.*')
                            ? 'active menu-open' : ''}}">
                        <a href="#">
                            <i span class="fa fa-calendar-times-o"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Pelaporan</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{request()->routeIs('mahasiswa.prestasi-skpi.index') || request()->routeIs('mahasiswa.prestasi-skpi.*')  ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.prestasi-skpi.index')}}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                Prestasi</a>
                            </li>
                            {{--
                            <li class="{{request()->routeIs('mahasiswa.organisasi.index') || request()->routeIs('mahasiswa.organisasi.*')  ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.organisasi.index')}}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                Organisasi Mahasiswa</a>
                            </li>
                            --}}
                        </ul>
                    </li>

                    <li class="header">LAIN-LAIN</li>
                    <li class="treeview {{request()->routeIs('mahasiswa.pengajuan-cuti.index') || request()->routeIs('mahasiswa.pengajuan-cuti.*') ||
                                            request()->routeIs('mahasiswa.penundaan-bayar.index') || request()->routeIs('mahasiswa.penundaan-bayar.*')
                            ? 'active menu-open' : ''}}">
                        <a href="#">
                            <i span class="fa fa-calendar-times-o"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Pengajuan</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{request()->routeIs('mahasiswa.pengajuan-cuti.index') || request()->routeIs('mahasiswa.pengajuan-cuti.*')  ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.pengajuan-cuti.index')}}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                Cuti Kuliah</a>
                            </li>
                            <li class="{{request()->routeIs('mahasiswa.penundaan-bayar.index') || request()->routeIs('mahasiswa.penundaan-bayar.*')  ? 'active' : ''}}">
                                <a href="{{route('mahasiswa.penundaan-bayar.index')}}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>
                                Penundaan Bayar</a>
                            </li>
                        </ul>
                    </li>
                    {{--
                    <li class="{{ request()->routeIs('mahasiswa.lain-lain.presiden-mahasiswa.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.lain-lain.presiden-mahasiswa.index') }}">
                            <i class="fa fa-check-square-o"></i>
                            <span>Pemilihan Capresma</span>
                        </a>å
                    </li>
                    --}}
                    @if (now()->isSameDay('2026-12-23'))
                        <li class="{{ request()->routeIs('mahasiswa.lain-lain.presiden-mahasiswa.*') ? 'active' : '' }}">
                            <a href="{{ route('mahasiswa.lain-lain.presiden-mahasiswa.tata-tertib') }}">
                                <i class="fa fa-check-square-o"></i>
                                <span>PEMIRA</span>
                            </a>
                        </li>
                    @endif
                    <li class="header">BANTUAN</li>
                    <li class="{{request()->routeIs('mahasiswa.bantuan.ganti-password') ? 'active' : ''}}">
                        <a href="{{route('mahasiswa.bantuan.ganti-password')}}">
                            <i class="fa fa-key"><span class="path1"></span><span class="path2"></span></i>
                            <span>Ganti Password</span>
                        </a>
                    </li>
                    <li>
                        <a href="http://repository.unsri.ac.id/id/eprint/154976">
                            <i class="fa fa-question"><span class="path1"></span><span class="path2"></span></i>
                            <span>Panduan Aplikasi</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <div class="sidebar-footer text-end">
        <a href="javascript:void(0)" class="link" data-bs-toggle="tooltip" title="Settings"><span
                class="icon-Settings-2"></span></a>
        {{-- <a href="mailbox.html" class="link" data-bs-toggle="tooltip" title="Email"><span
                class="icon-Mail"></span></a> --}}
        <a href="{{ route('logout') }}" class="link" data-bs-toggle="tooltip" title="Logout" onclick="event.preventDefault();
        document.getElementById('logout-form').submit();"><span class="icon-Lock-overturning"><span
                    class="path1"></span><span class="path2"></span></span></a>
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</aside>
