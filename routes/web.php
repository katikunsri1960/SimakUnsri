<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route("login");
});


Route::get('/akun-mahasiswa', [App\Http\Controllers\Auth\CreateAccountController::class, 'createAccountMahasiswa'])->name('create-account-mahasiswa');
// Route::get('/checkNim/{nim}', [App\Http\Controllers\Auth\CreateAccountController::class, 'checkNim'])->name('check-nim');
Route::get('/checkNim/{nim}', [App\Http\Controllers\Auth\CreateAccountController::class, 'checkNim'])->middleware('throttle:10,1')->name('checkNim');
Route::post('/store-akun', [App\Http\Controllers\Auth\CreateAccountController::class, 'storeAkun'])->name('store-akun');

Auth::routes([
    'register' => false,
    'reset' => false,
]);

Route::group(['middleware' => ['auth', 'auth.session']], function() {

    // Universal Routing untuk semua role
    Route::get('/get-prodi-by-fakultas', [App\Http\Controllers\UniversalController::class, 'get_prodi_by_fakultas'])->name('get-prodi-by-fakultas');

// ROUTE DIREKTORAT START
    // ROUTE DIREKTORAT PPTI START
    Route::group(['middleware' => ['role:dppti']], function(){
        Route::prefix('dppti')->group(function(){
            Route::redirect('/', '/dppti/dashboard');
            Route::get('/dashboard', [App\Http\Controllers\DPPTI\DashboardController::class, 'index'])->name('dppti');
            Route::get('/check-sync', [App\Http\Controllers\DPPTI\DashboardController::class, 'check_sync'])->name('dppti.check-sync');
            
            Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\DPPTI\DataMasterController::class, 'getProdi'])->name('dppti.mahasiswa.get-fak-prodi-ang');

            Route::prefix('data-master')->group(function(){
                Route::prefix('dosen')->group(function(){
                    Route::get('/daftar', [App\Http\Controllers\DPPTI\DataMasterController::class, 'dosen'])->name('dppti.data-master.dosen.index');
                    Route::get('/gelar', [App\Http\Controllers\DPPTI\DataMasterController::class, 'gelar_dosen'])->name('dppti.data-master.dosen.gelar');
                    Route::post('/store', [App\Http\Controllers\DPPTI\DataMasterController::class, 'gelar_dosen_store'])->name('dppti.data-master.dosen.gelar.store');
                });

                Route::prefix('mahasiswa')->group(function () {
                    Route::get('/', [App\Http\Controllers\DPPTI\DataMasterController::class, 'mahasiswa'])->name('dppti.mahasiswa');
                    Route::get('/data', [App\Http\Controllers\DPPTI\DataMasterController::class, 'mahasiswa_data'])->name('dppti.mahasiswa.data');
                });

                Route::prefix('predikat')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\DataMasterController::class, 'predikat'])->name('dppti.data-master.predikat');
                    Route::post('/', [App\Http\Controllers\DPPTI\DataMasterController::class, 'predikat_store'])->name('dppti.data-master.predikat.store');
                    Route::patch('/{predikat}', [App\Http\Controllers\DPPTI\DataMasterController::class, 'predikat_update'])->name('dppti.data-master.predikat.update');
                    Route::delete('/{predikat}', [App\Http\Controllers\DPPTI\DataMasterController::class, 'predikat_delete'])->name('dppti.data-master.predikat.delete');
                });
            });
            Route::prefix('tunda-bayar')->group(function() {
                Route::get('/', [App\Http\Controllers\DPPTI\TundaBayarController::class, 'index'])->name('dppti.tunda-bayar');
                Route::post('/approve/{tunda_bayar}', [App\Http\Controllers\DPPTI\TundaBayarController::class, 'approve'])->name('dppti.tunda-bayar.approve');
                Route::post('/decline/{tunda_bayar}', [App\Http\Controllers\DPPTI\TundaBayarController::class, 'decline'])->name('dppti.tunda-bayar.decline');
            });

            Route::prefix('beasiswa')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPTI\BeasiswaController::class, 'index'])->name('dppti.beasiswa');
                Route::get('/data', [App\Http\Controllers\DPPTI\BeasiswaController::class, 'data'])->name('dppti.beasiswa.data');
            });

            Route::prefix('transkrip-nilai')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPTI\TranskripController::class, 'index'])->name('dppti.transkrip-nilai');
                Route::get('/search', [App\Http\Controllers\DPPTI\TranskripController::class, 'search'])->name('dppti.transkrip-nilai.search');
                Route::get('/get-transkrip-nilai', [App\Http\Controllers\DPPTI\TranskripController::class, 'data'])->name('dppti.transkrip-nilai.get');
                Route::get('/download', [App\Http\Controllers\DPPTI\TranskripController::class, 'download'])->name('dppti.transkrip-nilai.download');
                Route::get('/{semester}/{id_reg}/khs', [App\Http\Controllers\DPPTI\TranskripController::class, 'khs'])->name('dppti.transkrip-nilai.khs');
            });

            Route::prefix('pejabat')->group(function(){
                Route::prefix('fakultas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\PejabatController::class, 'pejabat_fakultas'])->name('dppti.pejabat.fakultas');
                });

                Route::prefix('universitas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\PejabatController::class, 'pejabat_universitas'])->name('dppti.pejabat.universitas');
                    Route::post('/store', [App\Http\Controllers\DPPTI\PejabatController::class, 'pejabat_universitas_store'])->name('dppti.pejabat.universitas.store');
                });

            });

            Route::prefix('gelar-lulusan')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPTI\GelarLulusanController::class, 'index'])->name('dppti.gelar-lulusan');
                Route::get('/edit/{id_gelar}', [App\Http\Controllers\DPPTI\GelarLulusanController::class, 'edit'])->name('dppti.gelar-lulusan.edit');
                Route::get('/get-prodi', [App\Http\Controllers\DPPTI\GelarLulusanController::class, 'get_prodi'])->name('dppti.gelar-lulusan.get-prodi');
                Route::post('/update', [App\Http\Controllers\DPPTI\GelarLulusanController::class, 'update'])->name('dppti.gelar-lulusan.update');
                Route::post('/store', [App\Http\Controllers\DPPTI\GelarLulusanController::class, 'store'])->name('dppti.gelar-lulusan.store');
            });

            Route::prefix('pengajuan-cuti')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPTI\PengajuanCutiController::class, 'index'])->name('dppti.pengajuan-cuti');
                Route::post('/approve/{cuti}', [App\Http\Controllers\DPPTI\PengajuanCutiController::class, 'cuti_approve'])->name('dppti.pengajuan-cuti.approve');
                Route::post('/decline/{cuti}', [App\Http\Controllers\DPPTI\PengajuanCutiController::class, 'pembatalan_cuti'])->name('dppti.pengajuan-cuti.decline');
            });

            Route::prefix('monitoring')->group(function(){
                Route::prefix('pengisian-krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'pengisian_krs'])->name('dppti.monitoring.pengisian-krs');
                    Route::get('/detail-mahasiswa-aktif/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_mahasiswa_aktif'])->name('dppti.monitoring.pengisian-krs.detail-mahasiswa-aktif');
                    Route::get('/detail-aktif-min-tujuh/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_aktif_min_tujuh'])->name('dppti.monitoring.pengisian-krs.detail-aktif-min-tujuh');
                    Route::get('/detail-isi-krs/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_isi_krs'])->name('dppti.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/detail-approved-krs/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_approved_krs'])->name('dppti.monitoring.pengisian-krs.detail-approved-krs');
                    Route::get('/detail-not-approved-krs/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_not_approved_krs'])->name('dppti.monitoring.pengisian-krs.detail-not-approved-krs');
                    Route::get('/tidak-isi-krs/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'tidak_isi_krs'])->name('dppti.monitoring.pengisian-krs.tidak-isi-krs');
                    Route::get('/mahasiswa-up-tujuh/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'mahasiswa_up_tujuh'])->name('dppti.monitoring.pengisian-krs.mahasiswa-up-tujuh');
                });

                Route::prefix('pengisian-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'pengisian_nilai'])->name('dppti.monitoring.pengisian-nilai');
                    Route::get('/detail/{mode}/{dosen}/{prodi}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'pengisian_nilai_detail'])->name('dppti.monitoring.pengisian-nilai.detail');
                    Route::get('/get-data', [App\Http\Controllers\DPPTI\MonitoringController::class, 'pengisian_nilai_data'])->name('dppti.monitoring.pengisian-nilai.data');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'lulus_do'])->name('dppti.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\DPPTI\MonitoringController::class, 'lulus_do_data'])->name('dppti.monitoring.lulus-do.data');
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa');
                    Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-total');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-prodi');
                });

                Route::prefix('status-aipt')->group(function(){
                    // Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'status_aipt'])->name('dppti.monitoring.status-aipt');
                    Route::get('/dosen', [App\Http\Controllers\DPPTI\MonitoringAIPTController::class, 'dosen_aipt'])->name('dppti.monitoring.status-aipt.dosen');
                    Route::get('/mahasiswa', [App\Http\Controllers\DPPTI\MonitoringAIPTController::class, 'mahasiswa_aipt'])->name('dppti.monitoring.status-aipt.mahasiswa');
                    Route::get('/mahasiswa/data', [App\Http\Controllers\DPPTI\MonitoringAIPTController::class, 'mahasiswa_aipt_data'])->name('dppti.monitoring.status-aipt.mahasiswa.data');
                    // Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-total');
                    // Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-prodi');
                });


                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'status_ukt'])->name('dppti.monitoring.status-ukt');
                    Route::get('/data', [App\Http\Controllers\DPPTI\MonitoringController::class, 'status_ukt_data'])->name('dppti.monitoring.status-ukt.data');
                    Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\Universitas\MonitoringController::class, 'getProdi'])->name('dppti.monitoring.status-ukt.getProdi');
                });

                Route::prefix('cpl-kurikulum')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'cpl'])->name('dppti.monitoring.cpl-kurikulum');
                    Route::get('/detail', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_cpl'])->name('dppti.monitoring.cpl-kurikulum.detail');
                });
            });

            Route::prefix('usept-prodi')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPTI\UseptController::class, 'index'])->name('dppti.usept-prodi');
                // Route::post('/store/{kurikulum}', [App\Http\Controllers\DPPTI\UseptController::class, 'store'])->name('dppti.usept-prodi.store');
            });

            Route::prefix('yudisium')->group(function(){

                // Route::prefix('pengaturan')->group(function(){
                //     Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'pengaturan'])->name('dppti.yudisium.pengaturan');
                //     Route::post('/store', [App\Http\Controllers\DPPTI\YudisiumController::class, 'pengaturan_store'])->name('dppti.yudisium.pengaturan.store');
                //     Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'pengaturan_update'])->name('dppti.yudisium.pengaturan.update');
                //     Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'pengaturan_delete'])->name('dppti.yudisium.pengaturan.delete');
                // });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'peserta'])->name('dppti.yudisium.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'approve'])->name('dppti.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'approve'])->name('dppti.yudisium.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'decline'])->name('dppti.yudisium.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DPPTI\YudisiumController::class, 'peserta_data'])->name('dppti.yudisium.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DPPTI\YudisiumController::class, 'peserta_data_approved'])->name('dppti.yudisium.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DPPTI\YudisiumController::class, 'peserta_data_approved_transkrip'])->name('dppti.yudisium.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'peserta_formulir'])->name('dppti.yudisium.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'ijazah_terakhir'])->name('dppti.yudisium.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DPPTI\YudisiumController::class, 'update_foto'])->name('dppti.yudisium.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DPPTI\YudisiumController::class, 'update_predikat'])->name('dppti.yudisium.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'registrasi_ijazah'])->name('dppti.yudisium.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DPPTI\YudisiumController::class, 'registrasi_ijazah_upload'])->name('dppti.yudisium.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DPPTI\YudisiumController::class, 'registrasi_ijazah_store'])->name('dppti.yudisium.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'registrasi_ijazah_update'])->name('dppti.yudisium.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DPPTI\YudisiumController::class, 'registrasi_ijazah_destroy'])->name('dppti.yudisium.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DPPTI\YudisiumController::class, 'get_mahasiswa'])->name('dppti.yudisium.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'perbaikan_data'])->name('dppti.yudisium.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DPPTI\YudisiumController::class, 'search_perbaikan_data'])->name('dppti.yudisium.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DPPTI\YudisiumController::class, 'data_perbaikan_data'])->name('dppti.yudisium.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DPPTI\YudisiumController::class, 'store_perbaikan_data'])->name('dppti.yudisium.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'ijazah'])->name('dppti.yudisium.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DPPTI\YudisiumController::class, 'ijazah_download_excel'])->name('dppti.yudisium.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\YudisiumController::class, 'ijazah_download_pdf'])->name('dppti.yudisium.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'transkrip'])->name('dppti.yudisium.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\YudisiumController::class, 'transkrip_download_pdf'])->name('dppti.yudisium.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'album'])->name('dppti.yudisium.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\YudisiumController::class, 'album_download_pdf'])->name('dppti.yudisium.album.download-pdf');
                });

                Route::prefix('usept')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\YudisiumController::class, 'usept'])->name('dppti.yudisium.usept.index');
                });
            });

            Route::prefix('wisuda')->group(function(){

                Route::prefix('pengaturan')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'pengaturan'])->name('dppti.wisuda.pengaturan');
                    Route::post('/store', [App\Http\Controllers\DPPTI\WisudaController::class, 'pengaturan_store'])->name('dppti.wisuda.pengaturan.store');
                    Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DPPTI\WisudaController::class, 'pengaturan_update'])->name('dppti.wisuda.pengaturan.update');
                    Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DPPTI\WisudaController::class, 'pengaturan_delete'])->name('dppti.wisuda.pengaturan.delete');
                });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta'])->name('dppti.wisuda.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\WisudaController::class, 'approve'])->name('dppti.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\WisudaController::class, 'approve'])->name('dppti.wisuda.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DPPTI\WisudaController::class, 'decline'])->name('dppti.wisuda.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_data'])->name('dppti.wisuda.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_data_approved'])->name('dppti.wisuda.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_data_approved_transkrip'])->name('dppti.wisuda.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_formulir'])->name('dppti.wisuda.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DPPTI\WisudaController::class, 'ijazah_terakhir'])->name('dppti.wisuda.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DPPTI\WisudaController::class, 'update_foto'])->name('dppti.wisuda.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DPPTI\WisudaController::class, 'update_predikat'])->name('dppti.wisuda.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'registrasi_ijazah'])->name('dppti.wisuda.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DPPTI\WisudaController::class, 'registrasi_ijazah_upload'])->name('dppti.wisuda.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DPPTI\WisudaController::class, 'registrasi_ijazah_store'])->name('dppti.wisuda.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DPPTI\WisudaController::class, 'registrasi_ijazah_update'])->name('dppti.wisuda.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DPPTI\WisudaController::class, 'registrasi_ijazah_destroy'])->name('dppti.wisuda.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DPPTI\WisudaController::class, 'get_mahasiswa'])->name('dppti.wisuda.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'perbaikan_data'])->name('dppti.wisuda.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DPPTI\WisudaController::class, 'search_perbaikan_data'])->name('dppti.wisuda.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DPPTI\WisudaController::class, 'data_perbaikan_data'])->name('dppti.wisuda.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DPPTI\WisudaController::class, 'store_perbaikan_data'])->name('dppti.wisuda.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'ijazah'])->name('dppti.wisuda.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DPPTI\WisudaController::class, 'ijazah_download_excel'])->name('dppti.wisuda.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\WisudaController::class, 'ijazah_download_pdf'])->name('dppti.wisuda.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'transkrip'])->name('dppti.wisuda.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\WisudaController::class, 'transkrip_download_pdf'])->name('dppti.wisuda.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\WisudaController::class, 'album'])->name('dppti.wisuda.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\WisudaController::class, 'album_download_pdf'])->name('dppti.wisuda.album.download-pdf');
                    Route::get('/peserta-dp', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_data_album_dp'])->name('dppti.wisuda.peserta.data_album_dp');
                    Route::get('/peserta-non-dp', [App\Http\Controllers\DPPTI\WisudaController::class, 'peserta_data_album'])->name('dppti.wisuda.album.peserta');
                    Route::post('/wisuda/update-no-urut', [App\Http\Controllers\DPPTI\WisudaController::class, 'updateNoUrut'])->name('dppti.wisuda.album.update-no-urut');
                });

                Route::prefix('skpi')->group(function(){
                    Route::get('/', [App\Http\Controllers\DPPTI\SKPIController::class, 'index'])->name('dppti.skpi.data.index');
                    Route::get('/data', [App\Http\Controllers\DPPTI\SKPIController::class, 'skpi_data'])->name('dppti.skpi.data.get-data');
                    Route::get('/download-pdf', [App\Http\Controllers\DPPTI\SKPIController::class, 'skpi_download_pdf'])->name('dppti.skpi.download-pdf');
                    Route::post('/update-nomor-surat',[App\Http\Controllers\DPPTI\SKPIController::class, 'update_nomor_surat'])->name('dppti.skpi.update-nomor-surat');
                    Route::get('/detail/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'detail_skpi_mahasiswa'])->name('dppti.skpi.data.detail');
                    Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'approve_skpi'])->name('dppti.skpi.data.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'decline_skpi'])->name('dppti.skpi.data.decline');
                });
            });

            Route::prefix('skpi')->group(function () {
                Route::get('bidang', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'index'])->name('dppti.skpi.bidang.index');
                Route::get('bidang/create', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'create'])->name('dppti.skpi.bidang.create');
                Route::post('bidang/store', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'store'])->name('dppti.skpi.bidang.store');
                Route::get('bidang/edit/{id}', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'edit'])->name('dppti.skpi.bidang.edit');
                Route::put('bidang/update/{id}', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'update'])->name('dppti.skpi.bidang.update');
                Route::delete('bidang/delete/{id}', [App\Http\Controllers\DPPTI\SKPIBidangKegiatanController::class,'destroy'])->name('dppti.skpi.bidang.destroy');

                Route::get('jenis', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'index'])->name('dppti.skpi.jenis.index');
                Route::get('jenis/create', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'create'])->name('dppti.skpi.jenis.create');
                Route::post('jenis/store', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'store'])->name('dppti.skpi.jenis.store');
                Route::get('jenis/edit/{id}', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'edit'])->name('dppti.skpi.jenis.edit');
                Route::put('jenis/update/{id}', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'update'])->name('dppti.skpi.jenis.update');
                Route::delete('jenis/delete/{id}', [App\Http\Controllers\DPPTI\SKPIJenisKegiatanController::class,'destroy'])->name('dppti.skpi.jenis.destroy');

                // Route::get('/', [App\Http\Controllers\DPPTI\SKPIController::class, 'index'])->name('dppti.skpi.data.index');
                // Route::get('/data', [App\Http\Controllers\DPPTI\SKPIController::class, 'skpi_data'])->name('dppti.skpi.data.get-data');
                // Route::get('/detail/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'detail_skpi_mahasiswa'])->name('dppti.skpi.data.detail');
                // Route::put('/update/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'update_detail_skpi'])->name('dppti.skpi.data.detail.update');
                // Route::post('/approve/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'approve_skpi'])->name('dppti.skpi.data.approve');
                // Route::post('/decline/{id}', [App\Http\Controllers\DPPTI\SKPIController::class, 'decline_skpi'])->name('dppti.skpi.data.decline');

            });
        });
    });
    // ROUTE DIREKTORAT PPTI END

    // ROUTE DIREKTORAT AKADEMIK START
    Route::group(['middleware' => ['role:dak']], function(){
        Route::prefix('dak')->group(function(){
            Route::redirect('/', '/dak/dashboard');
            Route::get('/dashboard', [App\Http\Controllers\DAK\DashboardController::class, 'index'])->name('dak');
            Route::get('/check-sync', [App\Http\Controllers\DAK\DashboardController::class, 'check_sync'])->name('bak.check-sync');
            
            Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\DAK\DataMasterController::class, 'getProdi'])->name('bak.mahasiswa.get-fak-prodi-ang');

            Route::prefix('data-master')->group(function(){
                Route::prefix('predikat')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\DataMasterController::class, 'predikat'])->name('bak.data-master.predikat');
                    Route::post('/', [App\Http\Controllers\DAK\DataMasterController::class, 'predikat_store'])->name('bak.data-master.predikat.store');
                    Route::patch('/{predikat}', [App\Http\Controllers\DAK\DataMasterController::class, 'predikat_update'])->name('bak.data-master.predikat.update');
                    Route::delete('/{predikat}', [App\Http\Controllers\DAK\DataMasterController::class, 'predikat_delete'])->name('bak.data-master.predikat.delete');
                });

                Route::prefix('mahasiswa')->group(function () {
                    Route::get('/', [App\Http\Controllers\DAK\DataMasterController::class, 'mahasiswa'])->name('bak.mahasiswa');
                    Route::get('/data', [App\Http\Controllers\DAK\DataMasterController::class, 'mahasiswa_data'])->name('bak.mahasiswa.data');
                });
            });
            Route::prefix('tunda-bayar')->group(function() {
                Route::get('/', [App\Http\Controllers\DAK\TundaBayarController::class, 'index'])->name('bak.tunda-bayar');
                Route::post('/approve/{tunda_bayar}', [App\Http\Controllers\DAK\TundaBayarController::class, 'approve'])->name('bak.tunda-bayar.approve');
                Route::post('/decline/{tunda_bayar}', [App\Http\Controllers\DAK\TundaBayarController::class, 'decline'])->name('bak.tunda-bayar.decline');
            });

            Route::prefix('beasiswa')->group(function(){
                Route::get('/', [App\Http\Controllers\DAK\BeasiswaController::class, 'index'])->name('bak.beasiswa');
                Route::get('/data', [App\Http\Controllers\DAK\BeasiswaController::class, 'data'])->name('bak.beasiswa.data');
            });

            Route::prefix('transkrip-nilai')->group(function(){
                Route::get('/', [App\Http\Controllers\DAK\TranskripController::class, 'index'])->name('bak.transkrip-nilai');
                Route::get('/search', [App\Http\Controllers\DAK\TranskripController::class, 'search'])->name('bak.transkrip-nilai.search');
                Route::get('/get-transkrip-nilai', [App\Http\Controllers\DAK\TranskripController::class, 'data'])->name('bak.transkrip-nilai.get');
                Route::get('/download', [App\Http\Controllers\DAK\TranskripController::class, 'download'])->name('bak.transkrip-nilai.download');
                Route::get('/{semester}/{id_reg}/khs', [App\Http\Controllers\DAK\TranskripController::class, 'khs'])->name('bak.transkrip-nilai.khs');
            });

            Route::prefix('pejabat')->group(function(){
                Route::prefix('fakultas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\PejabatController::class, 'pejabat_fakultas'])->name('bak.pejabat.fakultas');
                });

                Route::prefix('universitas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\PejabatController::class, 'pejabat_universitas'])->name('bak.pejabat.universitas');
                    Route::post('/store', [App\Http\Controllers\DAK\PejabatController::class, 'pejabat_universitas_store'])->name('bak.pejabat.universitas.store');
                });

            });

            Route::prefix('gelar-lulusan')->group(function(){
                Route::get('/', [App\Http\Controllers\DAK\GelarLulusanController::class, 'index'])->name('bak.gelar-lulusan');
                Route::get('/edit/{id_gelar}', [App\Http\Controllers\DAK\GelarLulusanController::class, 'edit'])->name('bak.gelar-lulusan.edit');
                Route::get('/get-prodi', [App\Http\Controllers\DAK\GelarLulusanController::class, 'get_prodi'])->name('bak.gelar-lulusan.get-prodi');
                Route::post('/update', [App\Http\Controllers\DAK\GelarLulusanController::class, 'update'])->name('bak.gelar-lulusan.update');
                Route::post('/store', [App\Http\Controllers\DAK\GelarLulusanController::class, 'store'])->name('bak.gelar-lulusan.store');
            });

            Route::prefix('pengajuan-cuti')->group(function(){
                Route::get('/', [App\Http\Controllers\DAK\PengajuanCutiController::class, 'index'])->name('bak.pengajuan-cuti');
                Route::post('/approve/{cuti}', [App\Http\Controllers\DAK\PengajuanCutiController::class, 'cuti_approve'])->name('bak.pengajuan-cuti.approve');
                Route::post('/decline/{cuti}', [App\Http\Controllers\DAK\PengajuanCutiController::class, 'pembatalan_cuti'])->name('bak.pengajuan-cuti.decline');
            });

            Route::prefix('monitoring')->group(function(){
                Route::prefix('pengisian-krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'pengisian_krs'])->name('bak.monitoring.pengisian-krs');
                    Route::get('/detail-mahasiswa-aktif/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_mahasiswa_aktif'])->name('bak.monitoring.pengisian-krs.detail-mahasiswa-aktif');
                    Route::get('/detail-aktif-min-tujuh/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_aktif_min_tujuh'])->name('bak.monitoring.pengisian-krs.detail-aktif-min-tujuh');
                    Route::get('/detail-isi-krs/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_isi_krs'])->name('bak.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/detail-approved-krs/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_approved_krs'])->name('bak.monitoring.pengisian-krs.detail-approved-krs');
                    Route::get('/detail-not-approved-krs/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_not_approved_krs'])->name('bak.monitoring.pengisian-krs.detail-not-approved-krs');
                    Route::get('/tidak-isi-krs/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'tidak_isi_krs'])->name('bak.monitoring.pengisian-krs.tidak-isi-krs');
                    Route::get('/mahasiswa-up-tujuh/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'mahasiswa_up_tujuh'])->name('bak.monitoring.pengisian-krs.mahasiswa-up-tujuh');
                });

                Route::prefix('pengisian-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'pengisian_nilai'])->name('bak.monitoring.pengisian-nilai');
                    Route::get('/detail/{mode}/{dosen}/{prodi}', [App\Http\Controllers\DAK\MonitoringController::class, 'pengisian_nilai_detail'])->name('bak.monitoring.pengisian-nilai.detail');
                    Route::get('/get-data', [App\Http\Controllers\DAK\MonitoringController::class, 'pengisian_nilai_data'])->name('bak.monitoring.pengisian-nilai.data');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'lulus_do'])->name('bak.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\DAK\MonitoringController::class, 'lulus_do_data'])->name('bak.monitoring.lulus-do.data');
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'status_mahasiswa'])->name('bak.monitoring.status-mahasiswa');
                    Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('bak.monitoring.status-mahasiswa.detail-total');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('bak.monitoring.status-mahasiswa.detail-prodi');
                });

                Route::prefix('status-aipt')->group(function(){
                    // Route::get('/', [App\Http\Controllers\DPPTI\MonitoringController::class, 'status_aipt'])->name('dppti.monitoring.status-aipt');
                    Route::get('/dosen', [App\Http\Controllers\DAK\MonitoringAIPTController::class, 'dosen_aipt'])->name('bak.monitoring.status-aipt.dosen');
                    Route::get('/mahasiswa', [App\Http\Controllers\DAK\MonitoringAIPTController::class, 'mahasiswa_aipt'])->name('bak.monitoring.status-aipt.mahasiswa');
                    Route::get('/mahasiswa/data', [App\Http\Controllers\DAK\MonitoringAIPTController::class, 'mahasiswa_aipt_data'])->name('bak.monitoring.status-aipt.mahasiswa.data');
                    Route::get('/mahasiswa/export-excel', [App\Http\Controllers\DAK\MonitoringAIPTController::class, 'mahasiswa_aipt_excel'])->name('bak.monitoring.status-aipt.mahasiswa.export-excel');
    // Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-total');
                    // Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DPPTI\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('dppti.monitoring.status-mahasiswa.detail-prodi');
                });

                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'status_ukt'])->name('bak.monitoring.status-ukt');
                    // Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('bak.monitoring.status-ukt.detail-total');
                    // Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('bak.monitoring.status-ukt.detail-prodi');
                });

                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'status_ukt'])->name('bak.monitoring.status-ukt');
                    Route::get('/data', [App\Http\Controllers\DAK\MonitoringController::class, 'status_ukt_data'])->name('bak.monitoring.status-ukt.data');
                    Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\Universitas\MonitoringController::class, 'getProdi'])->name('bak.monitoring.status-ukt.getProdi');
                });

                Route::prefix('cpl-kurikulum')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\MonitoringController::class, 'cpl'])->name('bak.monitoring.cpl-kurikulum');
                    Route::get('/detail', [App\Http\Controllers\DAK\MonitoringController::class, 'detail_cpl'])->name('bak.monitoring.cpl-kurikulum.detail');
                });
            });

            Route::prefix('usept-prodi')->group(function(){
                Route::get('/', [App\Http\Controllers\DAK\UseptController::class, 'index'])->name('bak.usept-prodi');
                Route::post('/store/{kurikulum}', [App\Http\Controllers\DAK\UseptController::class, 'store'])->name('bak.usept-prodi.store');
            });

            Route::prefix('yudisium')->group(function(){

                // Route::prefix('pengaturan')->group(function(){
                //     Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'pengaturan'])->name('bak.yudisium.pengaturan');
                //     Route::post('/store', [App\Http\Controllers\DAK\YudisiumController::class, 'pengaturan_store'])->name('bak.yudisium.pengaturan.store');
                //     Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DAK\YudisiumController::class, 'pengaturan_update'])->name('bak.yudisium.pengaturan.update');
                //     Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DAK\YudisiumController::class, 'pengaturan_delete'])->name('bak.yudisium.pengaturan.delete');
                // });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'peserta'])->name('bak.yudisium.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DAK\YudisiumController::class, 'approve'])->name('bak.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DAK\YudisiumController::class, 'approve'])->name('bak.yudisium.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DAK\YudisiumController::class, 'decline'])->name('bak.yudisium.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DAK\YudisiumController::class, 'peserta_data'])->name('bak.yudisium.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DAK\YudisiumController::class, 'peserta_data_approved'])->name('bak.yudisium.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DAK\YudisiumController::class, 'peserta_data_approved_transkrip'])->name('bak.yudisium.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DAK\YudisiumController::class, 'peserta_formulir'])->name('bak.yudisium.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DAK\YudisiumController::class, 'ijazah_terakhir'])->name('bak.yudisium.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DAK\YudisiumController::class, 'update_foto'])->name('bak.yudisium.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DAK\YudisiumController::class, 'update_predikat'])->name('bak.yudisium.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'registrasi_ijazah'])->name('bak.yudisium.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DAK\YudisiumController::class, 'registrasi_ijazah_upload'])->name('bak.yudisium.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DAK\YudisiumController::class, 'registrasi_ijazah_store'])->name('bak.yudisium.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DAK\YudisiumController::class, 'registrasi_ijazah_update'])->name('bak.yudisium.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DAK\YudisiumController::class, 'registrasi_ijazah_destroy'])->name('bak.yudisium.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DAK\YudisiumController::class, 'get_mahasiswa'])->name('bak.yudisium.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'perbaikan_data'])->name('bak.yudisium.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DAK\YudisiumController::class, 'search_perbaikan_data'])->name('bak.yudisium.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DAK\YudisiumController::class, 'data_perbaikan_data'])->name('bak.yudisium.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DAK\YudisiumController::class, 'store_perbaikan_data'])->name('bak.yudisium.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'ijazah'])->name('bak.yudisium.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DAK\YudisiumController::class, 'ijazah_download_excel'])->name('bak.yudisium.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\YudisiumController::class, 'ijazah_download_pdf'])->name('bak.yudisium.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'transkrip'])->name('bak.yudisium.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\YudisiumController::class, 'transkrip_download_pdf'])->name('bak.yudisium.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'album'])->name('bak.yudisium.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\YudisiumController::class, 'album_download_pdf'])->name('bak.yudisium.album.download-pdf');
                });

                Route::prefix('usept')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\YudisiumController::class, 'usept'])->name('bak.yudisium.usept.index');
                });
            });

            Route::prefix('wisuda')->group(function(){

                Route::prefix('pengaturan')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'pengaturan'])->name('bak.wisuda.pengaturan');
                    Route::post('/store', [App\Http\Controllers\DAK\WisudaController::class, 'pengaturan_store'])->name('bak.wisuda.pengaturan.store');
                    Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DAK\WisudaController::class, 'pengaturan_update'])->name('bak.wisuda.pengaturan.update');
                    Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DAK\WisudaController::class, 'pengaturan_delete'])->name('bak.wisuda.pengaturan.delete');
                });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'peserta'])->name('bak.wisuda.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DAK\WisudaController::class, 'approve'])->name('bak.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DAK\WisudaController::class, 'approve'])->name('bak.wisuda.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DAK\WisudaController::class, 'decline'])->name('bak.wisuda.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_data'])->name('bak.wisuda.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_data_approved'])->name('bak.wisuda.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_data_approved_transkrip'])->name('bak.wisuda.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_formulir'])->name('bak.wisuda.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DAK\WisudaController::class, 'ijazah_terakhir'])->name('bak.wisuda.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DAK\WisudaController::class, 'update_foto'])->name('bak.wisuda.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DAK\WisudaController::class, 'update_predikat'])->name('bak.wisuda.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'registrasi_ijazah'])->name('bak.wisuda.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DAK\WisudaController::class, 'registrasi_ijazah_upload'])->name('bak.wisuda.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DAK\WisudaController::class, 'registrasi_ijazah_store'])->name('bak.wisuda.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DAK\WisudaController::class, 'registrasi_ijazah_update'])->name('bak.wisuda.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DAK\WisudaController::class, 'registrasi_ijazah_destroy'])->name('bak.wisuda.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DAK\WisudaController::class, 'get_mahasiswa'])->name('bak.wisuda.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'perbaikan_data'])->name('bak.wisuda.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DAK\WisudaController::class, 'search_perbaikan_data'])->name('bak.wisuda.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DAK\WisudaController::class, 'data_perbaikan_data'])->name('bak.wisuda.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DAK\WisudaController::class, 'store_perbaikan_data'])->name('bak.wisuda.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'ijazah'])->name('bak.wisuda.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DAK\WisudaController::class, 'ijazah_download_excel'])->name('bak.wisuda.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\WisudaController::class, 'ijazah_download_pdf'])->name('bak.wisuda.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'transkrip'])->name('bak.wisuda.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\WisudaController::class, 'transkrip_download_pdf'])->name('bak.wisuda.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\WisudaController::class, 'album'])->name('bak.wisuda.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\WisudaController::class, 'album_download_pdf'])->name('bak.wisuda.album.download-pdf');
                    Route::get('/peserta-dp', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_data_album_dp'])->name('bak.wisuda.peserta.data_album_dp');
                    Route::get('/peserta-non-dp', [App\Http\Controllers\DAK\WisudaController::class, 'peserta_data_album'])->name('bak.wisuda.album.peserta');
                    Route::post('/wisuda/update-no-urut', [App\Http\Controllers\DAK\WisudaController::class, 'updateNoUrut'])->name('bak.wisuda.album.update-no-urut');
                    Route::post('/import-no-urut', [App\Http\Controllers\DAK\WisudaController::class, 'importNoUrut'])->name('bak.wisuda.album.import-no-urut');
                });

                Route::prefix('skpi')->group(function(){
                    Route::get('/', [App\Http\Controllers\DAK\SKPIController::class, 'index'])->name('bak.skpi.data.index');
                    Route::get('/data', [App\Http\Controllers\DAK\SKPIController::class, 'skpi_data'])->name('bak.skpi.data.get-data');
                    Route::get('/download-pdf', [App\Http\Controllers\DAK\SKPIController::class, 'skpi_download_pdf'])->name('bak.skpi.download-pdf');
                    Route::post('/update-nomor-surat',[App\Http\Controllers\DAK\SKPIController::class, 'update_nomor_surat'])->name('bak.skpi.update-nomor-surat');
                    Route::get('/detail/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'detail_skpi_mahasiswa'])->name('bak.skpi.data.detail');
                    Route::post('/approve/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'approve_skpi'])->name('bak.skpi.data.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'decline_skpi'])->name('bak.skpi.data.decline');
                });
            });

            Route::prefix('skpi')->group(function () {
                Route::get('bidang', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'index'])->name('bak.skpi.bidang.index');
                Route::get('bidang/create', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'create'])->name('bak.skpi.bidang.create');
                Route::post('bidang/store', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'store'])->name('bak.skpi.bidang.store');
                Route::get('bidang/edit/{id}', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'edit'])->name('bak.skpi.bidang.edit');
                Route::put('bidang/update/{id}', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'update'])->name('bak.skpi.bidang.update');
                Route::delete('bidang/delete/{id}', [App\Http\Controllers\DAK\SKPIBidangKegiatanController::class,'destroy'])->name('bak.skpi.bidang.destroy');

                Route::get('jenis', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'index'])->name('bak.skpi.jenis.index');
                Route::get('jenis/create', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'create'])->name('bak.skpi.jenis.create');
                Route::post('jenis/store', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'store'])->name('bak.skpi.jenis.store');
                Route::get('jenis/edit/{id}', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'edit'])->name('bak.skpi.jenis.edit');
                Route::put('jenis/update/{id}', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'update'])->name('bak.skpi.jenis.update');
                Route::delete('jenis/delete/{id}', [App\Http\Controllers\DAK\SKPIJenisKegiatanController::class,'destroy'])->name('bak.skpi.jenis.destroy');

                // Route::get('/', [App\Http\Controllers\DAK\SKPIController::class, 'index'])->name('bak.skpi.data.index');
                // Route::get('/data', [App\Http\Controllers\DAK\SKPIController::class, 'skpi_data'])->name('bak.skpi.data.get-data');
                // Route::get('/detail/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'detail_skpi_mahasiswa'])->name('bak.skpi.data.detail');
                // Route::put('/update/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'update_detail_skpi'])->name('bak.skpi.data.detail.update');
                // Route::post('/approve/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'approve_skpi'])->name('bak.skpi.data.approve');
                // Route::post('/decline/{id}', [App\Http\Controllers\DAK\SKPIController::class, 'decline_skpi'])->name('bak.skpi.data.decline');

            });
        });
    });
    // ROUTE DIREKTORAT AKADEMIK END

    // ROUTE DIREKTORAT KEMAHASISWAAN START
    Route::group(['middleware' => ['role:ditmawa']], function(){
        Route::prefix('ditmawa')->group(function(){
            Route::redirect('/', '/ditmawa/dashboard');
            Route::get('/dashboard', [App\Http\Controllers\DITMAWA\DashboardController::class, 'index'])->name('ditmawa');
            Route::get('/check-sync', [App\Http\Controllers\DITMAWA\DashboardController::class, 'check_sync'])->name('ditmawa.check-sync');
            Route::get('/get-mahasiswa', [App\Http\Controllers\DITMAWA\DashboardController::class, 'get_mahasiswa'])->name('ditmawa.get-mahasiswa');
            // Route::get('/get-mahasiswa', [App\Http\Controllers\DITMAWA\DashboardController::class, 'get-mahasiswa'])->name('ditmawa.get-mahasiswa');
            
            Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'getProdi'])->name('ditmawa.mahasiswa.get-fak-prodi-ang');

            Route::prefix('data-master')->group(function(){
                Route::prefix('dosen')->group(function(){
                    Route::get('/daftar', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'dosen'])->name('ditmawa.data-master.dosen.index');
                    Route::get('/gelar', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'gelar_dosen'])->name('ditmawa.data-master.dosen.gelar');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'gelar_dosen_store'])->name('ditmawa.data-master.dosen.gelar.store');
                });

                Route::prefix('mahasiswa')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'mahasiswa'])->name('ditmawa.mahasiswa');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'mahasiswa_data'])->name('ditmawa.mahasiswa.data');
                });

                Route::prefix('predikat')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'predikat'])->name('ditmawa.data-master.predikat');
                    Route::post('/', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'predikat_store'])->name('ditmawa.data-master.predikat.store');
                    Route::patch('/{predikat}', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'predikat_update'])->name('ditmawa.data-master.predikat.update');
                    Route::delete('/{predikat}', [App\Http\Controllers\DITMAWA\DataMasterController::class, 'predikat_delete'])->name('ditmawa.data-master.predikat.delete');
                });
            });
            Route::prefix('tunda-bayar')->group(function() {
                Route::get('/', [App\Http\Controllers\DITMAWA\TundaBayarController::class, 'index'])->name('ditmawa.tunda-bayar');
                Route::post('/approve/{tunda_bayar}', [App\Http\Controllers\DITMAWA\TundaBayarController::class, 'approve'])->name('ditmawa.tunda-bayar.approve');
                Route::post('/decline/{tunda_bayar}', [App\Http\Controllers\DITMAWA\TundaBayarController::class, 'decline'])->name('ditmawa.tunda-bayar.decline');
            });

            // Route Prestasi Mahasiswa Akun Ditmawa
            Route::prefix('data-prestasi')->group(function () {
                Route::prefix('prestasi-belmawa')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'belmawa_index'])->name('ditmawa.data-prestasi.belmawa.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'belmawa_approve'])->name('ditmawa.data-prestasi.belmawa.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'belmawa_decline'])->name('ditmawa.data-prestasi.belmawa.decline');
                });
                Route::prefix('prestasi-mandiri')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'mandiri_index'])->name('ditmawa.data-prestasi.mandiri.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'mandiri_approve'])->name('ditmawa.data-prestasi.mandiri.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'mandiri_decline'])->name('ditmawa.data-prestasi.mandiri.decline');
                    Route::get('/create', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'create_mandiri'])->name('ditmawa.data-prestasi.mandiri.create');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'store_mandiri'])->name('ditmawa.data-prestasi.mandiri.store');
                    
                    // RUTE EDIT, UPDATE, DELETE DITMAWA
                    // Rute Action Edit, Update, Approve, Decline, Delete
                    Route::get('/detail/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'show'])->name('ditmawa.data-prestasi.mandiri.detail');
                    Route::get('/edit/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'edit'])->name('ditmawa.data-prestasi.mandiri.edit');
                    Route::put('/update/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'update'])->name('ditmawa.data-prestasi.mandiri.update');
                    Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'approve'])->name('ditmawa.data-prestasi.mandiri.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'decline'])->name('ditmawa.data-prestasi.mandiri.decline');
                    Route::delete('/delete/{id}', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'destroy'])->name('ditmawa.data-prestasi.mandiri.delete');
                    
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'get_mahasiswa'])->name('ditmawa.data-prestasi.mandiri.get-mahasiswa');
                    Route::get('/get-dosen', [App\Http\Controllers\DITMAWA\PrestasiMahasiswaController::class, 'get_dosen'])->name('ditmawa.data-prestasi.mandiri.get-dosen');
                });
            });

            Route::prefix('beasiswa')->group(function(){
                Route::get('/', [App\Http\Controllers\DITMAWA\BeasiswaController::class, 'index'])->name('ditmawa.beasiswa');
                Route::get('/data', [App\Http\Controllers\DITMAWA\BeasiswaController::class, 'data'])->name('ditmawa.beasiswa.data');
            });

            Route::prefix('transkrip-nilai')->group(function(){
                Route::get('/', [App\Http\Controllers\DITMAWA\TranskripController::class, 'index'])->name('ditmawa.transkrip-nilai');
                Route::get('/search', [App\Http\Controllers\DITMAWA\TranskripController::class, 'search'])->name('ditmawa.transkrip-nilai.search');
                Route::get('/get-transkrip-nilai', [App\Http\Controllers\DITMAWA\TranskripController::class, 'data'])->name('ditmawa.transkrip-nilai.get');
                Route::get('/download', [App\Http\Controllers\DITMAWA\TranskripController::class, 'download'])->name('ditmawa.transkrip-nilai.download');
                Route::get('/{semester}/{id_reg}/khs', [App\Http\Controllers\DITMAWA\TranskripController::class, 'khs'])->name('ditmawa.transkrip-nilai.khs');
            });

            Route::prefix('pejabat')->group(function(){
                Route::prefix('fakultas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\PejabatController::class, 'pejabat_fakultas'])->name('ditmawa.pejabat.fakultas');
                });

                Route::prefix('universitas')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\PejabatController::class, 'pejabat_universitas'])->name('ditmawa.pejabat.universitas');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\PejabatController::class, 'pejabat_universitas_store'])->name('ditmawa.pejabat.universitas.store');
                });

            });

            Route::prefix('gelar-lulusan')->group(function(){
                Route::get('/', [App\Http\Controllers\DITMAWA\GelarLulusanController::class, 'index'])->name('ditmawa.gelar-lulusan');
                Route::get('/edit/{id_gelar}', [App\Http\Controllers\DITMAWA\GelarLulusanController::class, 'edit'])->name('ditmawa.gelar-lulusan.edit');
                Route::get('/get-prodi', [App\Http\Controllers\DITMAWA\GelarLulusanController::class, 'get_prodi'])->name('ditmawa.gelar-lulusan.get-prodi');
                Route::post('/update', [App\Http\Controllers\DITMAWA\GelarLulusanController::class, 'update'])->name('ditmawa.gelar-lulusan.update');
                Route::post('/store', [App\Http\Controllers\DITMAWA\GelarLulusanController::class, 'store'])->name('ditmawa.gelar-lulusan.store');
            });

            Route::prefix('pengajuan-cuti')->group(function(){
                Route::get('/', [App\Http\Controllers\DITMAWA\PengajuanCutiController::class, 'index'])->name('ditmawa.pengajuan-cuti');
                Route::post('/approve/{cuti}', [App\Http\Controllers\DITMAWA\PengajuanCutiController::class, 'cuti_approve'])->name('ditmawa.pengajuan-cuti.approve');
                Route::post('/decline/{cuti}', [App\Http\Controllers\DITMAWA\PengajuanCutiController::class, 'pembatalan_cuti'])->name('ditmawa.pengajuan-cuti.decline');
            });

            Route::prefix('monitoring')->group(function(){
                Route::prefix('pengisian-krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'pengisian_krs'])->name('ditmawa.monitoring.pengisian-krs');
                    Route::get('/detail-mahasiswa-aktif/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_mahasiswa_aktif'])->name('ditmawa.monitoring.pengisian-krs.detail-mahasiswa-aktif');
                    Route::get('/detail-aktif-min-tujuh/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_aktif_min_tujuh'])->name('ditmawa.monitoring.pengisian-krs.detail-aktif-min-tujuh');
                    Route::get('/detail-isi-krs/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_isi_krs'])->name('ditmawa.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/detail-approved-krs/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_approved_krs'])->name('ditmawa.monitoring.pengisian-krs.detail-approved-krs');
                    Route::get('/detail-not-approved-krs/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_not_approved_krs'])->name('ditmawa.monitoring.pengisian-krs.detail-not-approved-krs');
                    Route::get('/tidak-isi-krs/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'tidak_isi_krs'])->name('ditmawa.monitoring.pengisian-krs.tidak-isi-krs');
                    Route::get('/mahasiswa-up-tujuh/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'mahasiswa_up_tujuh'])->name('ditmawa.monitoring.pengisian-krs.mahasiswa-up-tujuh');
                });

                Route::prefix('pengisian-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'pengisian_nilai'])->name('ditmawa.monitoring.pengisian-nilai');
                    Route::get('/detail/{mode}/{dosen}/{prodi}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'pengisian_nilai_detail'])->name('ditmawa.monitoring.pengisian-nilai.detail');
                    Route::get('/get-data', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'pengisian_nilai_data'])->name('ditmawa.monitoring.pengisian-nilai.data');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'lulus_do'])->name('ditmawa.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'lulus_do_data'])->name('ditmawa.monitoring.lulus-do.data');
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'status_mahasiswa'])->name('ditmawa.monitoring.status-mahasiswa');
                    Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('ditmawa.monitoring.status-mahasiswa.detail-total');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('ditmawa.monitoring.status-mahasiswa.detail-prodi');
                });

                Route::prefix('status-aipt')->group(function(){
                    // Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'status_aipt'])->name('ditmawa.monitoring.status-aipt');
                    Route::get('/dosen', [App\Http\Controllers\DITMAWA\MonitoringAIPTController::class, 'dosen_aipt'])->name('ditmawa.monitoring.status-aipt.dosen');
                    Route::get('/mahasiswa', [App\Http\Controllers\DITMAWA\MonitoringAIPTController::class, 'mahasiswa_aipt'])->name('ditmawa.monitoring.status-aipt.mahasiswa');
                    Route::get('/mahasiswa/data', [App\Http\Controllers\DITMAWA\MonitoringAIPTController::class, 'mahasiswa_aipt_data'])->name('ditmawa.monitoring.status-aipt.mahasiswa.data');
                    // Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('ditmawa.monitoring.status-mahasiswa.detail-total');
                    // Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('ditmawa.monitoring.status-mahasiswa.detail-prodi');
                });


                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'status_ukt'])->name('ditmawa.monitoring.status-ukt');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'status_ukt_data'])->name('ditmawa.monitoring.status-ukt.data');
                    Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\Universitas\MonitoringController::class, 'getProdi'])->name('ditmawa.monitoring.status-ukt.getProdi');
                });

                Route::prefix('cpl-kurikulum')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'cpl'])->name('ditmawa.monitoring.cpl-kurikulum');
                    Route::get('/detail', [App\Http\Controllers\DITMAWA\MonitoringController::class, 'detail_cpl'])->name('ditmawa.monitoring.cpl-kurikulum.detail');
                });
            });

            Route::prefix('usept-prodi')->group(function(){
                Route::get('/', [App\Http\Controllers\DITMAWA\UseptController::class, 'index'])->name('ditmawa.usept-prodi');
                // Route::post('/store/{kurikulum}', [App\Http\Controllers\DITMAWA\UseptController::class, 'store'])->name('ditmawa.usept-prodi.store');
            });

            Route::prefix('yudisium')->group(function(){

                // Route::prefix('pengaturan')->group(function(){
                //     Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'pengaturan'])->name('ditmawa.yudisium.pengaturan');
                //     Route::post('/store', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'pengaturan_store'])->name('ditmawa.yudisium.pengaturan.store');
                //     Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'pengaturan_update'])->name('ditmawa.yudisium.pengaturan.update');
                //     Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'pengaturan_delete'])->name('ditmawa.yudisium.pengaturan.delete');
                // });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'peserta'])->name('ditmawa.yudisium.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'approve'])->name('ditmawa.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'approve'])->name('ditmawa.yudisium.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'decline'])->name('ditmawa.yudisium.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'peserta_data'])->name('ditmawa.yudisium.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'peserta_data_approved'])->name('ditmawa.yudisium.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'peserta_data_approved_transkrip'])->name('ditmawa.yudisium.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'peserta_formulir'])->name('ditmawa.yudisium.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'ijazah_terakhir'])->name('ditmawa.yudisium.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'update_foto'])->name('ditmawa.yudisium.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'update_predikat'])->name('ditmawa.yudisium.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'registrasi_ijazah'])->name('ditmawa.yudisium.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'registrasi_ijazah_upload'])->name('ditmawa.yudisium.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'registrasi_ijazah_store'])->name('ditmawa.yudisium.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'registrasi_ijazah_update'])->name('ditmawa.yudisium.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'registrasi_ijazah_destroy'])->name('ditmawa.yudisium.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'get_mahasiswa'])->name('ditmawa.yudisium.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'perbaikan_data'])->name('ditmawa.yudisium.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'search_perbaikan_data'])->name('ditmawa.yudisium.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'data_perbaikan_data'])->name('ditmawa.yudisium.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'store_perbaikan_data'])->name('ditmawa.yudisium.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'ijazah'])->name('ditmawa.yudisium.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'ijazah_download_excel'])->name('ditmawa.yudisium.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'ijazah_download_pdf'])->name('ditmawa.yudisium.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'transkrip'])->name('ditmawa.yudisium.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'transkrip_download_pdf'])->name('ditmawa.yudisium.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'album'])->name('ditmawa.yudisium.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'album_download_pdf'])->name('ditmawa.yudisium.album.download-pdf');
                });

                Route::prefix('usept')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\YudisiumController::class, 'usept'])->name('ditmawa.yudisium.usept.index');
                });
            });

            Route::prefix('wisuda')->group(function(){

                Route::prefix('pengaturan')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'pengaturan'])->name('ditmawa.wisuda.pengaturan');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\WisudaController::class, 'pengaturan_store'])->name('ditmawa.wisuda.pengaturan.store');
                    Route::patch('/update/{periodeWisuda}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'pengaturan_update'])->name('ditmawa.wisuda.pengaturan.update');
                    Route::delete('/delete/{periodeWisuda}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'pengaturan_delete'])->name('ditmawa.wisuda.pengaturan.delete');
                });

                Route::prefix('peserta')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta'])->name('ditmawa.wisuda.peserta');
                    // Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'approve'])->name('ditmawa.wisuda.peserta.approve');
                    Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'approve'])->name('ditmawa.wisuda.peserta.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'decline'])->name('ditmawa.wisuda.peserta.decline');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_data'])->name('ditmawa.wisuda.peserta.data');
                    Route::get('/data_approved', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_data_approved'])->name('ditmawa.wisuda.peserta.data_approved');
                    Route::get('/data_approved_transkrip', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_data_approved_transkrip'])->name('ditmawa.wisuda.peserta.data_approved_transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_formulir'])->name('ditmawa.wisuda.peserta.formulir');
                    Route::get('/ijazah/{id}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'ijazah_terakhir'])->name('ditmawa.wisuda.peserta.ijazah');

                    Route::post('/update-foto', [App\Http\Controllers\DITMAWA\WisudaController::class, 'update_foto'])->name('ditmawa.wisuda.peserta.update-foto');
                    Route::post('/update-predikat', [App\Http\Controllers\DITMAWA\WisudaController::class, 'update_predikat'])->name('ditmawa.wisuda.peserta.update-predikat');
                });

                Route::prefix('registrasi-ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'registrasi_ijazah'])->name('ditmawa.wisuda.registrasi-ijazah.index');
                    Route::post('/upload', [App\Http\Controllers\DITMAWA\WisudaController::class, 'registrasi_ijazah_upload'])->name('ditmawa.wisuda.registrasi-ijazah.upload');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\WisudaController::class, 'registrasi_ijazah_store'])->name('ditmawa.wisuda.registrasi-ijazah.store');
                    Route::patch('/update/{idmanual}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'registrasi_ijazah_update'])->name('ditmawa.wisuda.registrasi-ijazah.update');
                    Route::delete('/delete/{idmanual}', [App\Http\Controllers\DITMAWA\WisudaController::class, 'registrasi_ijazah_destroy'])->name('ditmawa.wisuda.registrasi-ijazah.delete');
                    Route::get('/get-mahasiswa', [App\Http\Controllers\DITMAWA\WisudaController::class, 'get_mahasiswa'])->name('ditmawa.wisuda.registrasi-ijazah.get-mahasiswa');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'perbaikan_data'])->name('ditmawa.wisuda.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\DITMAWA\WisudaController::class, 'search_perbaikan_data'])->name('ditmawa.wisuda.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\DITMAWA\WisudaController::class, 'data_perbaikan_data'])->name('ditmawa.wisuda.perbaikan-data.get');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\WisudaController::class, 'store_perbaikan_data'])->name('ditmawa.wisuda.perbaikan-data.store');
                });

                Route::prefix('ijazah')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'ijazah'])->name('ditmawa.wisuda.ijazah.index');
                    Route::get('/download-excel', [App\Http\Controllers\DITMAWA\WisudaController::class, 'ijazah_download_excel'])->name('ditmawa.wisuda.ijazah.download-excel');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\WisudaController::class, 'ijazah_download_pdf'])->name('ditmawa.wisuda.ijazah.download-pdf');
                });

                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'transkrip'])->name('ditmawa.wisuda.transkrip.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\WisudaController::class, 'transkrip_download_pdf'])->name('ditmawa.wisuda.transkrip.download-pdf');
                });

                Route::prefix('album')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\WisudaController::class, 'album'])->name('ditmawa.wisuda.album.index');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\WisudaController::class, 'album_download_pdf'])->name('ditmawa.wisuda.album.download-pdf');
                    Route::get('/peserta-dp', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_data_album_dp'])->name('ditmawa.wisuda.peserta.data_album_dp');
                    Route::get('/peserta-non-dp', [App\Http\Controllers\DITMAWA\WisudaController::class, 'peserta_data_album'])->name('ditmawa.wisuda.album.peserta');
                    Route::post('/wisuda/update-no-urut', [App\Http\Controllers\DITMAWA\WisudaController::class, 'updateNoUrut'])->name('ditmawa.wisuda.album.update-no-urut');
                });

                Route::prefix('skpi')->group(function(){
                    Route::get('/', [App\Http\Controllers\DITMAWA\SKPIController::class, 'index'])->name('ditmawa.skpi.data.index');
                    Route::get('/data', [App\Http\Controllers\DITMAWA\SKPIController::class, 'skpi_data'])->name('ditmawa.skpi.data.get-data');
                    Route::get('/download-pdf', [App\Http\Controllers\DITMAWA\SKPIController::class, 'skpi_download_pdf'])->name('ditmawa.skpi.download-pdf');
                    Route::post('/update-nomor-surat',[App\Http\Controllers\DITMAWA\SKPIController::class, 'update_nomor_surat'])->name('ditmawa.skpi.update-nomor-surat');
                    Route::get('/detail/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'detail_skpi_mahasiswa'])->name('ditmawa.skpi.data.detail');
                    Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'approve_skpi'])->name('ditmawa.skpi.data.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'decline_skpi'])->name('ditmawa.skpi.data.decline');
                });
            });

            Route::prefix('skpi')->group(function () {
                Route::prefix('bidang')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'index'])->name('ditmawa.skpi.bidang.index');
                    Route::get('/create', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'create'])->name('ditmawa.skpi.bidang.create');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'store'])->name('ditmawa.skpi.bidang.store');
                    Route::get('/edit/{id}', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'edit'])->name('ditmawa.skpi.bidang.edit');
                    Route::put('/update/{id}', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'update'])->name('ditmawa.skpi.bidang.update');
                    Route::delete('/delete/{id}', [App\Http\Controllers\DITMAWA\SKPIBidangKegiatanController::class,'destroy'])->name('ditmawa.skpi.bidang.destroy');     
                });

                Route::prefix('sub-bidang')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'index'])->name('ditmawa.skpi.sub-bidang.index');
                    Route::get('/create', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'create'])->name('ditmawa.skpi.sub-bidang.create');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'store'])->name('ditmawa.skpi.sub-bidang.store');
                    Route::get('/edit/{id}', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'edit'])->name('ditmawa.skpi.sub-bidang.edit');
                    Route::put('/update/{id}', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'update'])->name('ditmawa.skpi.sub-bidang.update');
                    Route::delete('/delete/{id}', [App\Http\Controllers\DITMAWA\SKPISubBidangKegiatanController::class,'destroy'])->name('ditmawa.skpi.sub-bidang.destroy');     
                });

                Route::prefix('jenis')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'index'])->name('ditmawa.skpi.jenis.index');
                    Route::get('/create', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'create'])->name('ditmawa.skpi.jenis.create');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'store'])->name('ditmawa.skpi.jenis.store');
                    Route::get('/edit/{id}', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'edit'])->name('ditmawa.skpi.jenis.edit');
                    Route::put('/update/{id}', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'update'])->name('ditmawa.skpi.jenis.update');
                    Route::delete('/delete/{id}', [App\Http\Controllers\DITMAWA\SKPIJenisKegiatanController::class,'destroy'])->name('ditmawa.skpi.jenis.destroy');
 
                });
                
                // Route::get('/', [App\Http\Controllers\DITMAWA\SKPIController::class, 'index'])->name('ditmawa.skpi.data.index');
                // Route::get('/data', [App\Http\Controllers\DITMAWA\SKPIController::class, 'skpi_data'])->name('ditmawa.skpi.data.get-data');
                // Route::get('/detail/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'detail_skpi_mahasiswa'])->name('ditmawa.skpi.data.detail');
                // Route::put('/update/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'update_detail_skpi'])->name('ditmawa.skpi.data.detail.update');
                // Route::post('/approve/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'approve_skpi'])->name('ditmawa.skpi.data.approve');
                // Route::post('/decline/{id}', [App\Http\Controllers\DITMAWA\SKPIController::class, 'decline_skpi'])->name('ditmawa.skpi.data.decline');

            });

            //LAIN-LAIN
            Route::prefix('presiden-mahasiswa')->group(function () {
                Route::prefix('/kandidat')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\PresmaController::class, 'index'])->name('ditmawa.presiden-mahasiswa.kandidat.index');
                    Route::get('/create', [App\Http\Controllers\DITMAWA\PresmaController::class, 'create'])->name('ditmawa.presiden-mahasiswa.kandidat.create');
                    Route::post('/store', [App\Http\Controllers\DITMAWA\PresmaController::class, 'store'])->name('ditmawa.presiden-mahasiswa.kandidat.store');
                    Route::get('/{id}/edit', [App\Http\Controllers\DITMAWA\PresmaController::class, 'edit'])->name('ditmawa.presiden-mahasiswa.kandidat.edit');
                    Route::put('/{id}/update', [App\Http\Controllers\DITMAWA\PresmaController::class, 'update'])->name('ditmawa.presiden-mahasiswa.kandidat.update');
                    Route::delete('/{id}/destroy', [App\Http\Controllers\DITMAWA\PresmaController::class, 'destroy'])->name('ditmawa.presiden-mahasiswa.kandidat.destroy');
                });
                Route::prefix('/hasil-vote')->group(function () {
                    Route::get('/', [App\Http\Controllers\DITMAWA\PresmaController::class, 'hasilVote'])->name('ditmawa.presiden-mahasiswa.hasil.index');
                    Route::get('/export', [App\Http\Controllers\DITMAWA\PresmaController::class, 'exportHasilVote'])->name('ditmawa.presiden-mahasiswa.hasil.export');
                });

            });
        });
    });
    // ROUTE DIREKTORAT KEMAHASISWAAN END

    // ROUTE DIREKTORAT PPM START
    Route::group(['middleware' => ['role:dppm']], function(){
        Route::prefix('dppm')->group(function(){
            Route::get('/', [App\Http\Controllers\DPPM\DashboardController::class, 'index'])->name('dppm.dashboard');

            Route::prefix('kuisioner')->group(function(){
                Route::get('/', [App\Http\Controllers\DPPM\KuisionerController::class, 'index'])->name('dppm.kuisioner');
                Route::get('/{id_prodi}', [App\Http\Controllers\DPPM\KuisionerController::class, 'kelas_kuliah'])->name('dppm.kuisioner.kelas-kuliah');
                Route::get('/prodi/{id_prodi}', [App\Http\Controllers\DPPM\KuisionerController::class, 'kelas_penjadwalan'])->name('dppm.kuisioner.kelas-penjadwalan');
                Route::get('/{id_kelas}/kuisioner', [App\Http\Controllers\DPPM\KuisionerController::class, 'kuisioner_kelas'])->name('dppm.kuisioner.kelas-penjadwalan.kuisioner');
                Route::get('/{id_matkul}/{semester}', [App\Http\Controllers\DPPM\KuisionerController::class, 'kuisioner_matkul'])->name('dppm.kuisioner.kelas-penjadwalan.kuisioner-matkul');
                Route::get('/{id_prodi}/{id_matkul}/{semester}/detail', [App\Http\Controllers\DPPM\KuisionerController::class, 'detail_kelas_penjadwalan'])->name('dppm.kuisioner.kelas-penjadwalan.detail');
                
            });

            //Route Bantuan
            Route::prefix('bantuan')->group(function () {
                Route::get('/ganti-password', [App\Http\Controllers\DPPM\GantiPasswordController::class, 'ganti_password'])->name('dppm.bantuan.ganti-password');
                Route::post('/proses-ganti-password', [App\Http\Controllers\DPPM\GantiPasswordController::class, 'proses_ganti_password'])->name('dppm.bantuan.proses-ganti-password');
            });
        });
    });
    // ROUTE DIREKTORAT PPM END


// ROUTE DIREKTORAT END



// ROUTE UNIVERSITAS START
    Route::group(['middleware' => ['role:univ']], function() {
        Route::get('/universitas', [App\Http\Controllers\Universitas\DashboardController::class, 'index'])->name('univ');
        Route::prefix('universitas')->group(function () {

            Route::get('/check-sync', [App\Http\Controllers\Universitas\DashboardController::class, 'check_sync'])->name('univ.check-sync');

            Route::get('/data-krs', [App\Http\Controllers\Universitas\DashboardController::class, 'index'])->name('univ.data-krs');

            Route::prefix('import')->group(function () {

                Route::get('/', [App\Http\Controllers\Universitas\ImportExternalController::class, 'index'])->name('univ.import.index');

                Route::get('/preview-reg', [App\Http\Controllers\Universitas\ImportExternalController::class, 'previewReg'])->name('univ.import.preview.reg');
                Route::post('/import-reg', [App\Http\Controllers\Universitas\ImportExternalController::class, 'importReg'])->name('univ.import.reg');
                
                Route::get('/preview-tagihan', [App\Http\Controllers\Universitas\ImportExternalController::class, 'previewTagihan'])->name('univ.import.keu.preview.tagihan');
                Route::post('/import-tagihan', [App\Http\Controllers\Universitas\ImportExternalController::class, 'importTagihan'])->name('univ.import.keu.tagihan');
                
                Route::get('/preview-pembayaran', [App\Http\Controllers\Universitas\ImportExternalController::class, 'previewPembayaran'])->name('univ.import.keu.preview.pembayaran');
                Route::post('/import-pembayaran', [App\Http\Controllers\Universitas\ImportExternalController::class, 'importPembayaran'])->name('univ.import.keu.pembayaran');
            });

            // Route::prefix('cuti-kuliah')->group(function(){
            //     Route::get('/', [App\Http\Controllers\Universitas\CutiController::class, 'index'])->name('univ.cuti-kuliah');
            //     Route::post('/store', [App\Http\Controllers\Universitas\CutiController::class, 'store'])->name('univ.cuti-kuliah.store');
            //     Route::get('/get-mahasiswa', [App\Http\Controllers\Universitas\CutiController::class, 'get_mahasiswa'])->name('univ.pengaturan.akun.get-mahasiswa');
            //     Route::get('/get-data-mahasiswa/{id_registrasi_mahasiswa}', [App\Http\Controllers\Universitas\CutiController::class, 'getMahasiswaData'])->name('univ.cuti-kuliah.get-data');
            //     Route::delete('/hapus-cuti/{id_cuti}', [App\Http\Controllers\Universitas\CutiController::class, 'delete'])->name('univ.cuti-kuliah.delete');
            // });

            Route::prefix('beasiswa')->group(function() {
                Route::get('/', [App\Http\Controllers\Universitas\BeasiswaController::class, 'index'])->name('univ.beasiswa');
                Route::post('/upload', [App\Http\Controllers\Universitas\BeasiswaController::class, 'beasiswa_upload'])->name('univ.beasiswa.upload');
                Route::post('/store', [App\Http\Controllers\Universitas\BeasiswaController::class, 'store'])->name('univ.beasiswa.store');
                Route::patch('/update/{beasiswa}', [App\Http\Controllers\Universitas\BeasiswaController::class, 'update'])->name('univ.beasiswa.update');
                Route::delete('/delete/{beasiswa}', [App\Http\Controllers\Universitas\BeasiswaController::class, 'delete'])->name('univ.beasiswa.delete');
                Route::get('/data', [App\Http\Controllers\Universitas\BeasiswaController::class, 'data'])->name('univ.beasiswa.data');
            });

            Route::prefix('p-bayar')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\PenundaanBayarController::class, 'index'])->name('univ.p-bayar');
                Route::post('upload', [App\Http\Controllers\Universitas\PenundaanBayarController::class, 'upload'])->name('univ.p-bayar.upload');
                Route::post('/store', [App\Http\Controllers\Universitas\PenundaanBayarController::class, 'store'])->name('univ.p-bayar.store');
                Route::patch('/update/{penundaan}', [App\Http\Controllers\Universitas\PenundaanBayarController::class, 'update'])->name('univ.p-bayar.update');
                Route::delete('/delete/{penundaan}', [App\Http\Controllers\Universitas\PenundaanBayarController::class, 'destroy'])->name('univ.p-bayar.delete');
            });

            Route::prefix('pembayaran-manual')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\PembayaranManualMahasiswaController::class, 'index'])->name('univ.pembayaran-manual');
                Route::post('/upload', [App\Http\Controllers\Universitas\PembayaranManualMahasiswaController::class, 'pembayaran_manual_upload'])->name('univ.pembayaran-manual.upload');
                Route::post('/store', [App\Http\Controllers\Universitas\PembayaranManualMahasiswaController::class, 'store'])->name('univ.pembayaran-manual.store');
                Route::patch('/update/{idmanual}', [App\Http\Controllers\Universitas\PembayaranManualMahasiswaController::class, 'update'])->name('univ.pembayaran-manual.update');
                Route::delete('/delete/{idmanual}', [App\Http\Controllers\Universitas\PembayaranManualMahasiswaController::class, 'destroy'])->name('univ.pembayaran-manual.delete');
            });

            Route::prefix('krs-manual')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\KRSManualController::class, 'index'])->name('univ.krs-manual');
                Route::post('/upload', [App\Http\Controllers\Universitas\KRSManualController::class, 'upload'])->name('univ.batas-isi-krs-manual.upload');
                Route::post('/store', [App\Http\Controllers\Universitas\KRSManualController::class, 'store'])->name('univ.batas-isi-krs-manual.store');
                Route::patch('/update/{id}', [App\Http\Controllers\Universitas\KRSManualController::class, 'update'])->name('univ.batas-isi-krs-manual.update');
                // Route::get('edit/{id}', [App\Http\Controllers\Universitas\KRSManualController::class, 'getDataById'])->name('univ.batas-isi-krs-manual.edit');
                // Route::put('/{id}', [App\Http\Controllers\Universitas\KRSManualController::class, 'update'])->name('univ.batas-isi-krs-manual.update');
                // // Route untuk mengambil data berdasarkan ID
                Route::get('/get-batas-isi-krs/{id}', [App\Http\Controllers\Universitas\KRSManualController::class, 'getDataById']);


                Route::delete('/delete/{idmanual}', [App\Http\Controllers\Universitas\KRSManualController::class, 'destroy'])->name('univ.batas-isi-krs-manual.delete');
            });

            Route::prefix('pembatalan-krs')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\KRSManualController::class, 'pembatalan_krs'])->name('univ.pembatalan-krs');
                Route::get('/data', [App\Http\Controllers\Universitas\KRSManualController::class, 'pembatalan_krs_data'])->name('univ.pembatalan-krs.data');
                Route::get('/store', [App\Http\Controllers\Universitas\KRSManualController::class, 'pembatalan_krs_store'])->name('univ.pembatalan-krs.store');
                Route::get('/approve', [App\Http\Controllers\Universitas\KRSManualController::class, 'pembatalan_krs_approve'])->name('univ.pembatalan-krs.approve');
            });

            Route::prefix('stop-out')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\CutiManualController::class, 'index'])->name('univ.cuti-manual');
                Route::post('/store', [App\Http\Controllers\Universitas\CutiManualController::class, 'store'])->name('univ.cuti-manual.store');
                // Route::get('/get-mahasiswa', [App\Http\Controllers\Universitas\CutiManualController::class, 'get_mahasiswa'])->name('univ.pengaturan.akun.get-mahasiswa');
                Route::get('/get-data-mahasiswa/{id_registrasi_mahasiswa}', [App\Http\Controllers\Universitas\CutiManualController::class, 'getMahasiswaData'])->name('univ.cuti-manual.get-data');
                Route::delete('/hapus-cuti/{id_cuti}', [App\Http\Controllers\Universitas\CutiManualController::class, 'delete'])->name('univ.cuti-manual.delete');
            });

            Route::prefix('kuisioner')->group(function(){
                Route::get('/', [App\Http\Controllers\Universitas\KuisionerController::class, 'index'])->name('univ.kuisioner');
                Route::post('/store', [App\Http\Controllers\Universitas\KuisionerController::class, 'store'])->name('univ.kuisioner.store');
                Route::patch('/update/{kuisioner}', [App\Http\Controllers\Universitas\KuisionerController::class, 'update'])->name('univ.kuisioner.update');
                Route::delete('/delete/{kuisioner}', [App\Http\Controllers\Universitas\KuisionerController::class, 'destroy'])->name('univ.kuisioner.delete');
            });

            Route::prefix('mahasiswa')->group(function () {
                Route::get('/', [App\Http\Controllers\Universitas\MahasiswaController::class, 'daftar_mahasiswa'])->name('univ.mahasiswa');
                Route::get('/data', [App\Http\Controllers\Universitas\MahasiswaController::class, 'daftar_mahasiswa_data'])->name('univ.mahasiswa.data');
                Route::get('/sync-mahasiswa', [App\Http\Controllers\Universitas\MahasiswaController::class, 'sync_mahasiswa'])->name('univ.mahasiswa.sync');
                Route::get('/sync-prestasi', [App\Http\Controllers\Universitas\MahasiswaController::class, 'sync_prestasi_mahasiswa'])->name('univ.mahasiswa.sync-prestasi');
            });

            Route::prefix('dosen')->group(function () {
                Route::get('/', [App\Http\Controllers\Universitas\DosenController::class, 'dosen'])->name('univ.dosen');
                // Route::get('/data', [App\Http\Controllers\Universitas\DosenController::class, 'daftar_dosen_data'])->name('univ.dosen.data');
                Route::get('/sync-dosen', [App\Http\Controllers\Universitas\DosenController::class, 'sync_dosen'])->name('univ.dosen.sync');
                Route::get('/sync-penugasan', [App\Http\Controllers\Universitas\DosenController::class, 'sync_penugasan_dosen'])->name('univ.dosen.sync-penugasan');
                Route::get('/sync-dosen-all', [App\Http\Controllers\Universitas\DosenController::class, 'sync_dosen_all'])->name('univ.dosen.sync-all');

                Route::get('/sync/list-jabatan-fungsional', [App\Http\Controllers\Universitas\DosenController::class, 'sync_list_jabatan_fungsional'])->name('univ.dosen.sync-jabatan-fungsional');
            });

            Route::prefix('referensi')->group(function () {
                Route::get('/prodi', [App\Http\Controllers\Universitas\ReferensiController::class, 'prodi'])->name('univ.referensi.prodi');
                Route::get('/sync-prodi', [App\Http\Controllers\Universitas\ReferensiController::class, 'sync_prodi'])->name('univ.referensi.prodi.sync');
                Route::get('/sync-referensi', [App\Http\Controllers\Universitas\ReferensiController::class, 'sync_referensi'])->name('univ.referensi.sync');
                Route::get('/sync-all-pt', [App\Http\Controllers\Universitas\ReferensiController::class, 'sync_all_pt'])->name('univ.referensi.sync-all-pt');
            });

            Route::prefix('kurikulum')->group(function () {
                Route::get('/', [App\Http\Controllers\Universitas\KurikulumController::class, 'index'])->name('univ.kurikulum');
                Route::get('/detail-kurikulum/{kurikulum}', [App\Http\Controllers\Universitas\KurikulumController::class, 'detail_kurikulum'])->name('univ.kurikulum.detail');
                Route::get('/sync-kurikulum', [App\Http\Controllers\Universitas\KurikulumController::class, 'sync_kurikulum'])->name('univ.kurikulum.sync');
                Route::post('/aktif-non-aktif-kurikulum/{kurikulum}', [App\Http\Controllers\Universitas\KurikulumController::class, 'is_active'])->name('univ.kurikulum.is-active');
            });

            Route::prefix('mata-kuliah')->group(function () {
                Route::get('/', [App\Http\Controllers\Universitas\KurikulumController::class, 'matkul'])->name('univ.mata-kuliah');
                Route::get('/data', [App\Http\Controllers\Universitas\KurikulumController::class, 'matkul_data'])->name('univ.mata-kuliah.data');
                Route::get('/sync-mata-kuliah', [App\Http\Controllers\Universitas\KurikulumController::class, 'sync_mata_kuliah'])->name('univ.mata-kuliah.sync');
                Route::get('/sync-rencana', [App\Http\Controllers\Universitas\KurikulumController::class, 'sync_rencana'])->name('univ.mata-kuliah.sync-rencana');
            });

            Route::prefix('monitoring')->group(function(){
                Route::prefix('update-akm')->group(function () {
                    Route::get('/', [App\Http\Controllers\Universitas\UpdateAKMController::class, 'akm'])->name('univ.monitoring.update-akm');
                    Route::get('/data', [App\Http\Controllers\Universitas\UpdateAKMController::class, 'data'])->name('univ.monitoring.update-akm.data');
                    Route::post('/hitung-ips', [App\Http\Controllers\Universitas\UpdateAKMController::class, 'hitungIps'])->name('univ.monitoring.update-akm.hitung-ips');
                    
                    // Route khusus untuk cek kalkulasi 1 mahasiswa secara sync (langsung)
                    Route::get('/test-hitung-ips', [App\Http\Controllers\Universitas\UpdateAKMController::class, 'testHitungIps'])->name('univ.monitoring.update-akm.test-hitung-ips');

                    Route::get('/check-sync', [App\Http\Controllers\Universitas\UpdateAKMController::class, 'getProgres'])->name('univ.get-progress');
                    Route::get('/progress-hitung-ips/{semester}', function ($semester) {
                        $progress = Cache::get("progress_hitung_ips_{$semester}", 0); // Default 0 jika tidak ada
                        return response()->json(['progress' => $progress]);
                    });
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'status_mahasiswa'])->name('univ.monitoring.status-mahasiswa');
                    Route::post('/generate-data', [App\Http\Controllers\Universitas\MonitoringController::class, 'generate_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.generate-data');

                    Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.detail-total');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.detail-prodi');
                });

                // Route::prefix('status-ukt')->group(function(){
                //     Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'status_ukt'])->name('univ.monitoring.status-ukt');
                //     // Route::post('/generate-data', [App\Http\Controllers\Universitas\MonitoringController::class, 'generate_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.generate-data');

                //     // Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.detail-total');
                //     // Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('univ.monitoring.status-mahasiswa.detail-prodi');
                // });

                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'status_ukt'])->name('univ.monitoring.status-ukt');
                    Route::get('/data', [App\Http\Controllers\Universitas\MonitoringController::class, 'status_ukt_data'])->name('univ.monitoring.status-ukt.data');
                    Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\Universitas\MonitoringController::class, 'getProdi'])->name('univ.monitoring.status-ukt.getProdi');
                });

                Route::prefix('perbaikan-data')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'perbaikan_pokok'])->name('univ.monitoring.perbaikan-data');
                    Route::get('/search', [App\Http\Controllers\Universitas\MonitoringController::class, 'search_perbaikan_pokok'])->name('univ.monitoring.perbaikan-data.search');
                    Route::get('/get-perbaikan-data', [App\Http\Controllers\Universitas\MonitoringController::class, 'perbaikan_pokok_data'])->name('univ.monitoring.perbaikan-data.get');
                    // Route::post('/store', [App\Http\Controllers\Universitas\MonitoringController::class, 'store_perbaikan_data'])->name('univ.monitoring.perbaikan-data.store');
                });

                Route::prefix('pengisian-krs')->group(function () {
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'pengisian_krs'])->name('univ.monitoring.pengisian-krs');
                    Route::get('/data', [App\Http\Controllers\Universitas\MonitoringController::class, 'pengisian_krs_data'])->name('univ.monitoring.pengisian-krs.data');
                    Route::get('/detail-mahasiswa-aktif/{prodi}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_mahasiswa_aktif'])->name('univ.monitoring.pengisian-krs.detail-mahasiswa-aktif');
                    Route::get('/detail-aktif-min-tujuh/{prodi}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_aktif_min_tujuh'])->name('univ.monitoring.pengisian-krs.detail-aktif-min-tujuh');
                    Route::get('/detail-isi-krs/{prodi}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_isi_krs'])->name('univ.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/detail-approved-krs/{prodi}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_approved_krs'])->name('univ.monitoring.pengisian-krs.detail-approved-krs');
                    Route::get('/detail-not-approved-krs/{prodi}', [App\Http\Controllers\Universitas\MonitoringController::class, 'detail_not_approved_krs'])->name('univ.monitoring.pengisian-krs.detail-not-approved-krs');

                    Route::post('/generate-data', [App\Http\Controllers\Universitas\MonitoringController::class, 'generateDataIsiKrs'])->name('univ.monitoring.pengisian-krs.generate-data');
                    Route::get('/check-progress', [App\Http\Controllers\Universitas\MonitoringController::class, 'checkProgress'])->name('univ.monitoring.pengisian-krs.check-progress');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'lulus_do'])->name('univ.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\Universitas\MonitoringController::class, 'lulus_do_data'])->name('univ.monitoring.lulus-do.data');
                });

                Route::prefix('upload-feeder')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'upload_feeder'])->name('univ.monitoring.upload-feeder');
                    Route::get('/data', [App\Http\Controllers\Universitas\MonitoringController::class, 'upload_feeder_data'])->name('univ.monitoring.upload-feeder.data');
                });

                Route::prefix('batch-job')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\MonitoringController::class, 'batch_job'])->name('univ.monitoring.batch-job');
                    Route::get('/data', [App\Http\Controllers\Universitas\MonitoringController::class, 'getUnfinishedBatches'])->name('univ.monitoring.batch-job.data');
                });
            });

            Route::prefix('feeder-upload')->group(function(){
                Route::prefix('akm')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'akm'])->name('univ.feeder-upload.akm');
                    Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'akm_data'])->name('univ.feeder-upload.akm.data');
                    Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'upload_akm'])->name('univ.feeder-upload.akm.upload');
                    Route::post('/upload-ajax', [App\Http\Controllers\Universitas\FeederUploadController::class, 'upload_akm_ajax'])->name('univ.feeder-upload.akm.upload-ajax');
                });

                Route::post('/ajax', [App\Http\Controllers\Universitas\FeederUploadController::class, 'upload_ajax'])->name('univ.feeder-upload.ajax');

                Route::prefix('mahasiswa')->group(function(){
                    Route::prefix('lulus-mahasiswa')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'lulus_mahasiswa'])->name('univ.feeder-upload.mahasiswa.lulus-mahasiswa');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'lulus_mahasiswa_upload'])->name('univ.feeder-upload.mahasiswa.lulus-mahasiswa.upload');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'lulus_mahasiswa_data'])->name('univ.feeder-upload.mahasiswa.lulus-mahasiswa.data');
                    });
                    
                    Route::prefix('biodata-mahasiswa')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'biodata_mahasiswa'])->name('univ.feeder-upload.mahasiswa.biodata-mahasiswa');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'biodata_mahasiswa_upload'])->name('univ.feeder-upload.mahasiswa.biodata-mahasiswa.upload');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'biodata_mahasiswa_data'])->name('univ.feeder-upload.mahasiswa.biodata-mahasiswa.data');
                    });
                });

                Route::prefix('mata-kuliah')->group(function(){
                    Route::prefix('rps')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'rps'])->name('univ.feeder-upload.mata-kuliah.rps');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'rps_upload'])->name('univ.feeder-upload.mata-kuliah.rps.upload');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'rps_data'])->name('univ.feeder-upload.mata-kuliah.rps.data');
                    });
                });
                Route::prefix('perkuliahan')->group(function(){
                    Route::prefix('kelas')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'kelas'])->name('univ.feeder-upload.perkuliahan.kelas');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'kelas_data'])->name('univ.feeder-upload.perkuliahan.kelas.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'kelas_upload'])->name('univ.feeder-upload.perkuliahan.kelas.upload');
                    });

                    Route::prefix('krs')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'krs'])->name('univ.feeder-upload.perkuliahan.krs');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'krs_data'])->name('univ.feeder-upload.perkuliahan.krs.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'krs_upload'])->name('univ.feeder-upload.perkuliahan.krs.upload');
                    });

                    Route::prefix('komponen-evaluasi')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'komponen_evaluasi'])->name('univ.feeder-upload.perkuliahan.komponen-evaluasi');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'komponen_evaluasi_data'])->name('univ.feeder-upload.perkuliahan.komponen-evaluasi.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'komponen_evaluasi_upload'])->name('univ.feeder-upload.perkuliahan.komponen-evaluasi.upload');
                    });

                    Route::prefix('nilai-komponen')->group(function() {
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_komponen'])->name('univ.feeder-upload.perkuliahan.nilai-komponen');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_komponen_data'])->name('univ.feeder-upload.perkuliahan.nilai-komponen.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_komponen_upload'])->name('univ.feeder-upload.perkuliahan.nilai-komponen.upload');
                    });

                    Route::prefix('nilai-kelas')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_kelas'])->name('univ.feeder-upload.perkuliahan.nilai-kelas');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_kelas_data'])->name('univ.feeder-upload.perkuliahan.nilai-kelas.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_kelas_upload'])->name('univ.feeder-upload.perkuliahan.nilai-kelas.upload');
                    });

                    Route::prefix('nilai-transfer')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_transfer'])->name('univ.feeder-upload.perkuliahan.nilai-transfer');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_transfer_data'])->name('univ.feeder-upload.perkuliahan.nilai-transfer.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_transfer_upload'])->name('univ.feeder-upload.perkuliahan.nilai-transfer.upload');
                    });

                    Route::prefix('dosen-ajar')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'dosen_ajar'])->name('univ.feeder-upload.perkuliahan.dosen-ajar');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'dosen_ajar_data'])->name('univ.feeder-upload.perkuliahan.dosen-ajar.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'dosen_ajar_upload'])->name('univ.feeder-upload.perkuliahan.dosen-ajar.upload');
                    });
                });

                Route::prefix('aktivitas')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'aktivitas'])->name('univ.feeder-upload.aktivitas');
                    Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'aktivitas_data'])->name('univ.feeder-upload.aktivitas.data');
                    Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'aktivitas_upload'])->name('univ.feeder-upload.aktivitas.upload');

                    Route::prefix('anggota')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'anggota'])->name('univ.feeder-upload.aktivitas.anggota');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'anggota_data'])->name('univ.feeder-upload.aktivitas.anggota.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'anggota_upload'])->name('univ.feeder-upload.aktivitas.anggota.upload');
                    });

                    Route::prefix('pembimbing')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'pembimbing'])->name('univ.feeder-upload.aktivitas.pembimbing');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'pembimbing_data'])->name('univ.feeder-upload.aktivitas.pembimbing.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'pembimbing_upload'])->name('univ.feeder-upload.aktivitas.pembimbing.upload');
                    });

                    Route::prefix('penguji')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'penguji'])->name('univ.feeder-upload.aktivitas.penguji');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'penguji_data'])->name('univ.feeder-upload.aktivitas.penguji.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'penguji_upload'])->name('univ.feeder-upload.aktivitas.penguji.upload');
                    });

                    Route::prefix('nilai-konversi')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_konversi'])->name('univ.feeder-upload.aktivitas.nilai-konversi');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_konversi_data'])->name('univ.feeder-upload.aktivitas.nilai-konversi.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'nilai_konversi_upload'])->name('univ.feeder-upload.aktivitas.nilai-konversi.upload');
                    });
                });

                Route::prefix('prestasi')->group(function(){
                    Route::prefix('mandiri')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\SimkatmawaUploadController::class, 'prestasi_mandiri'])->name('univ.feeder-upload.prestasi.mandiri');
                        Route::get('/data', [App\Http\Controllers\Universitas\SimkatmawaUploadController::class, 'prestasi_mandiri_data'])->name('univ.feeder-upload.prestasi.mandiri.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\SimkatmawaUploadController::class, 'prestasi_mandiri_upload'])->name('univ.feeder-upload.prestasi.mandiri.upload');
                    });
                });

                Route::prefix('pelengkap')->group(function(){
                    Route::prefix('periode-perkuliahan')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan_data'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan_upload'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.upload');
                        Route::post('/upload-ajax', [App\Http\Controllers\Universitas\FeederUploadController::class, 'upload_periode_perkuliahan_ajax'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.upload-ajax');
                    });
                });

                Route::prefix('pelengkap')->group(function(){
                    Route::prefix('periode-perkuliahan')->group(function(){
                        Route::get('/', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan');
                        Route::get('/data', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan_data'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.data');
                        Route::get('/upload', [App\Http\Controllers\Universitas\FeederUploadController::class, 'periode_perkuliahan_upload'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.upload');
                        Route::post('/upload-ajax', [App\Http\Controllers\Universitas\FeederUploadController::class, 'upload_periode_perkuliahan_ajax'])->name('univ.feeder-upload.pelengkap.periode-perkuliahan.upload-ajax');
                    });
                });
            });

            Route::prefix('perkuliahan')->group(function () {

                Route::prefix('nilai-perkuliahan')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'nilai_perkuliahan'])->name('univ.perkuliahan.nilai-perkuliahan');
                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_nilai_perkuliahan'])->name('univ.perkuliahan.nilai-perkuliahan.sync');
                    Route::get('/sync-nilai-komponen', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_nilai_komponen'])->name('univ.perkuliahan.nilai-perkuliahan.sync-nilai-komponen');
                });

                Route::prefix('kelas-kuliah')->group(function () {
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'kelas_kuliah'])->name('univ.perkuliahan.kelas-kuliah');
                    Route::get('/data', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'kelas_data'])->name('univ.perkuliahan.kelas-kuliah.data');
                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_kelas_kuliah'])->name('univ.perkuliahan.kelas-kuliah.sync');
                    Route::get('/sync-pengajar-kelas', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_pengajar_kelas'])->name('univ.perkuliahan.kelas-kuliah.sync-pengajar-kelas');
                    Route::get('/sync-peserta-kelas', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_peserta_kelas'])->name('univ.perkuliahan.kelas-kuliah.sync-peserta-kelas');

                    Route::get('/sync-komponen-evaluasi-kelas', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_komponen_evaluasi_kelas'])->name('univ.perkuliahan.kelas-kuliah.sync-komponen-evaluasi');
                });

                Route::prefix('aktivitas-kuliah')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah'])->name('univ.perkuliahan.aktivitas-kuliah');
                    Route::get('/data', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah_data'])->name('univ.perkuliahan.aktivitas-kuliah.data');
                    Route::post('/store', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah_store'])->name('univ.perkuliahan.aktivitas-kuliah.store');
                    Route::post('/upload', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah_upload'])->name('univ.perkuliahan.aktivitas-kuliah.upload');
                    Route::patch('/{id}/update', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah_update'])->name('univ.perkuliahan.aktivitas-kuliah.update');
                    Route::get('/{id}/edit', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_kuliah_edit'])->name('univ.perkuliahan.aktivitas-kuliah.edit');
                    Route::post('/hitung-akm', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'hitung_akm_per_id'])->name('univ.perkuliahan.aktivitas-kuliah.hitung-akm');

                    Route::post('/hitung-sks', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'hitung_sks_per_id'])->name('univ.perkuliahan.aktivitas-kuliah.hitung-sks');
                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_aktivitas_kuliah'])->name('univ.perkuliahan.aktivitas-kuliah.sync');
                });

                Route::prefix('aktivitas-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_mahasiswa'])->name('univ.perkuliahan.aktivitas-mahasiswa');
                    Route::get('/data', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_mahasiswa_data'])->name('univ.perkuliahan.aktivitas-mahasiswa.data');
                    Route::get('/edit/{id}', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_mahasiswa_edit'])->name('univ.perkuliahan.aktivitas-mahasiswa.edit');
                    Route::patch('/update/{id}', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'aktivitas_mahasiswa_update'])->name('univ.perkuliahan.aktivitas-mahasiswa.update');
                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_aktivitas_mahasiswa'])->name('univ.perkuliahan.aktivitas-mahasiswa.sync');
                    Route::get('/sync-anggota', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_anggota_aktivitas_mahasiswa'])->name('univ.perkuliahan.aktivitas-mahasiswa.sync-anggota');
                });


                Route::prefix('konversi-aktivitas')->group(function () {
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'konversi_aktivitas'])->name('univ.perkuliahan.konversi-aktivitas');
                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_konversi_aktivitas'])->name('univ.perkuliahan.konversi-aktivitas.sync');
                });

                // Routing Transkrip Perkuliahan UNIV
                Route::prefix('transkrip')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'transkrip'])->name('univ.perkuliahan.transkrip');

                    Route::get('/sync', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'sync_transkrip'])->name('univ.perkuliahan.transkrip.sync');

                    Route::get('/search', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'search_transkrip'])->name('univ.perkuliahan.transkrip.search');
                    Route::get('/get-data', [App\Http\Controllers\Universitas\PerkuliahanController::class, 'get_transkrip'])->name('univ.perkuliahan.transkrip.get');
                    Route::get('/delete', [App\Http\Controllers\Universitas\PerkuliahanController::class,'transkrip_delete'])->name('univ.perkuliahan.transkrip.delete');
                });
                
                Route::prefix('kehadiran')->group(function () {

                    Route::get('/semester-aktif', [App\Http\Controllers\Universitas\Kehadiran\NamaMataKuliahController::class, 'semester_aktif'])->name('universitas.perkuliahan.mk-elearning.sync');
                    Route::get('/mk-semester-aktif', [App\Http\Controllers\Universitas\Kehadiran\NamaMataKuliahController::class, 'proses_ambil_mk'])->name('universitas.perkuliahan.mk-elearning');
                    Route::get('/mk-elearning/ajax', [App\Http\Controllers\Universitas\Kehadiran\DataKehadiranController::class, 'mk_elearning_ajax'])->name('universitas.perkuliahan.mk-elearning.ajax');
                    Route::get('/cek-progres-ambil-mk', [App\Http\Controllers\Universitas\Kehadiran\NamaMataKuliahController::class, 'cek_progres_ambil_mk'])->name('universitas.perkuliahan.cek-progres-ambil-mk');


                    //KEHADIRAN MAHASISWA//
                    Route::get('/sinkronisasi-kehadiran-mahasiswa', [App\Http\Controllers\Universitas\Kehadiran\KehadiranMahasiswaController::class, 'kehadiran_mahasiswa'])->name('universitas.perkuliahan.kehadiran.sync');
                    Route::get('/kehadiran-mahasiswa', [App\Http\Controllers\Universitas\Kehadiran\KehadiranMahasiswaController::class, 'proses_update_kehadiran_mahasiswa'])->name('universitas.perkuliahan.kehadiran-mahasiswa');
                    Route::get('/cek-progres-sinkronisasi-mahasiswa', [App\Http\Controllers\Universitas\Kehadiran\KehadiranMahasiswaController::class, 'cek_sinkronisasi_mahasiswa'])->name('universitas.perkuliahan.progres-update-mahasiswa');
                    Route::get('/kehadiran-mahasiswa/ajax', [App\Http\Controllers\Universitas\Kehadiran\DataKehadiranController::class, 'kehadiran_mahasiswa_ajax'])->name('universitas.perkuliahan.kehadiran.ajax');                    
                    
                    
                    //KEHADIRAN DOSEN//
                    Route::get('/kehadiran-dosen', [App\Http\Controllers\Universitas\Kehadiran\KehadiranDosenController::class, 'proses_update'])
                        ->name('universitas.perkuliahan.kehadiran-dosen');
                    Route::get('/kehadiran-dosen/ajax', [App\Http\Controllers\Universitas\Kehadiran\DataKehadiranController::class, 'kehadiran_dosen_ajax'])
                        ->name('universitas.perkuliahan.kehadiran-dosen.ajax');
                    Route::get('/sync-kehadiran-dosen', [App\Http\Controllers\Universitas\Kehadiran\KehadiranDosenController::class, 'kehadiran_dosen'])
                        ->name('universitas.perkuliahan.kehadiran-dosen.sync');
                    Route::get('/cek-progres-kehadiran', [App\Http\Controllers\Universitas\Kehadiran\KehadiranDosenController::class, 'cek_progres'])
                        ->name('universitas.perkuliahan.update-kehadiran.cek-progres');

                    //REALISASI PERTEMUAN//
                    Route::get('/realisasi-pertemuan', [\App\Http\Controllers\Universitas\RealisasiPertemuanController::class, 'proses_update_realisasi'])
                        ->name('universitas.perkuliahan.realisasi-pertemuan');
                    Route::post('/update-realisasi-pertemuan', [\App\Http\Controllers\Universitas\RealisasiPertemuanController::class, 'update_realisasi_pertemuan'])
                        ->name('universitas.perkuliahan.update-realisasi');
                    Route::get('/cek-progress-realisasi', [\App\Http\Controllers\Universitas\RealisasiPertemuanController::class, 'cek_progres_update_realisasi'])
                        ->name('universitas.perkuliahan.update-realisasi.check-sync');
                    Route::get('/realisasi-pertemuan/data', [\App\Http\Controllers\Universitas\Kehadiran\DataKehadiranController::class, 'realisasi_pertemuan_ajax'])
                        ->name('universitas.perkuliahan.realisasi-pertemuan.ajax');
                });

            });

            Route::prefix('pengaturan')->group(function () {
                Route::get('/periode-perkuliahan', [App\Http\Controllers\Universitas\PengaturanController::class, 'periode_perkuliahan'])->name('univ.pengaturan.periode-perkuliahan');
                Route::post('/periode-perkuliahan', [App\Http\Controllers\Universitas\PengaturanController::class, 'periode_perkuliahan_upload'])->name('univ.pengaturan.periode-perkuliahan.upload');
                Route::get('/periode-perkuliahan/sync', [App\Http\Controllers\Universitas\PengaturanController::class, 'sync_periode_perkuliahan'])->name('univ.pengaturan.periode-perkuliahan.sync');

                Route::get('/semester-aktif', [App\Http\Controllers\Universitas\PengaturanController::class, 'semester_aktif'])->name('univ.pengaturan.semester-aktif');
                Route::post('/semester-aktif', [App\Http\Controllers\Universitas\PengaturanController::class, 'semester_aktif_store'])->name('univ.pengaturan.semester-aktif.store');

                Route::get('/skala-nilai', [App\Http\Controllers\Universitas\PengaturanController::class, 'skala_nilai'])->name('univ.pengaturan.skala-nilai');
                Route::get('/skala-nilai/sync', [App\Http\Controllers\Universitas\PengaturanController::class, 'sync_skala_nilai'])->name('univ.pengaturan.skala-nilai.sync');

                // Route Pengaturan akun
                Route::prefix('akun')->group(function(){
                    Route::get('/', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun'])->name('univ.pengaturan.akun');
                    Route::get('/data', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_data'])->name('univ.pengaturan.akun.data');
                    Route::post('/store', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_store'])->name('univ.pengaturan.akun.store');
                    Route::patch('/update/{user}', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_update'])->name('univ.pengaturan.akun.update');
                    Route::delete('/delete/{user}', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_destroy'])->name('univ.pengaturan.akun.delete');

                    Route::post('/create-lain', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_lain_create'])->name('univ.pengaturan.akun.create-lain');

                    Route::post('/dosen-store', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_dosen_create'])->name('univ.pengaturan.akun.dosen-store');
                    Route::get('/get-dosen', [App\Http\Controllers\Universitas\PengaturanController::class, 'get_dosen'])->name('univ.pengaturan.akun.get-dosen');

                    Route::get('/get-fakultas', [App\Http\Controllers\Universitas\PengaturanController::class, 'get_fakultas'])->name('univ.pengaturan.akun.get-fakultas');
                    Route::post('/fakultas-store', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_fakultas_create'])->name('univ.pengaturan.akun.fakultas-store');

                    Route::get('/get-mahasiswa', [App\Http\Controllers\Universitas\PengaturanController::class, 'get_mahasiswa'])->name('univ.pengaturan.akun.get-mahasiswa');
                    Route::post('/mahasiswa-store', [App\Http\Controllers\Universitas\PengaturanController::class, 'akun_mahasiswa_create'])->name('univ.pengaturan.akun.mahasiswa-store');
                });
            });
        });
    });

    // ROUTE PERTPUSTAKAAN START
    Route::group(['middleware' => ['role:perpus']], function(){
        Route::prefix('perpus')->group(function(){
            Route::get('/', [App\Http\Controllers\Perpus\DashboardController::class, 'index'])->name('perpus');

            Route::prefix('bebas-pustaka')->group(function(){
                Route::get('/', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'index'])->name('perpus.bebas-pustaka');
                Route::get('/list', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'list'])->name('perpus.bebas-pustaka.list');
                Route::get('/list-data', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'listData'])->name('perpus.bebas-pustaka.list-data');
                Route::post('/store', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'store'])->name('perpus.bebas-pustaka.store');
                Route::get('/get-data', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'getData'])->name('perpus.bebas-pustaka.get-data');

                Route::delete('/delete/{bebasPustaka}', [App\Http\Controllers\Perpus\BebasPustakaController::class, 'delete'])->name('perpus.bebas-pustaka.delete');

            });
        });
    });
    // ROUTE PERTPUSTAKAAN END

    // ROUTE FAKULTAS START
    Route::group(['middleware' => ['role:fakultas']], function(){
        Route::get('/fakultas', [App\Http\Controllers\Fakultas\DashboardController::class, 'index'])->name('fakultas');
        Route::get('/check-sync', [App\Http\Controllers\Fakultas\DashboardController::class, 'check_sync'])->name('fakultas.check-sync');

        Route::prefix('fakultas')->group(function() {
            //Route for Data Master
            Route::prefix('data-master')->group(function(){
                Route::get('/dosen', [App\Http\Controllers\Fakultas\DataMasterController::class, 'dosen'])->name('fakultas.data-master.dosen');

                Route::prefix('mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\DataMasterController::class, 'mahasiswa'])->name('fakultas.data-master.mahasiswa');
                    Route::get('/mahasiswa-data', [App\Http\Controllers\Fakultas\DataMasterController::class, 'mahasiswa_data'])->name('fakultas.data-master.mahasiswa.data');
                    Route::post('/set-pa/{mahasiswa}', [App\Http\Controllers\Fakultas\DataMasterController::class, 'set_pa'])->name('fakultas.data-master.mahasiswa.set-pa');
                    Route::post('/set-kurikulum/{mahasiswa}', [App\Http\Controllers\Fakultas\DataMasterController::class, 'set_kurikulum'])->name('fakultas.data-master.mahasiswa.set-kurikulum');
                    Route::post('/set-kurikulum-angkatan', [App\Http\Controllers\Fakultas\DataMasterController::class, 'set_kurikulum_angkatan'])->name('fakultas.data-master.mahasiswa.set-kurikulum-angkatan');
                });

                Route::prefix('pejabat-fakultas')->group(function(){
                    Route::get('/pejabat-fakultas', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'pejabat_fakultas'])->name('fakultas.data-master.pejabat-fakultas.devop');
                    Route::get('/', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'index'])->name('fakultas.data-master.pejabat-fakultas');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'get_dosen'])->name('fakultas.data-master.pejabat-fakultas.get-dosen');
                    Route::post('/store', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'store'])->name('fakultas.data-master.pejabat-fakultas.store');
                    Route::patch('/update/{id_pejabat}', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'update'])->name('fakultas.data-master.pejabat-fakultas.update');
                    Route::delete('/delete/{id_pejabat}', [App\Http\Controllers\Fakultas\Master\PejabatFakultasController::class, 'destroy'])->name('fakultas.data-master.pejabat-fakultas.delete');
                });
                Route::get('/biaya-kuliah', [App\Http\Controllers\Fakultas\DataMasterController::class, 'biaya_kuliah'])->name('fakultas.data-master.biaya-kuliah.devop');

                Route::get('/', [App\Http\Controllers\Fakultas\UnderDevelopmentController::class, 'index'])->name('fakultas.under-development');

                //Ruang Perkuliahan
                Route::prefix('ruang-perkuliahan')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\DataMasterController::class, 'ruang_perkuliahan'])->name('fakultas.data-master.ruang-perkuliahan');
                    Route::post('/store', [App\Http\Controllers\Fakultas\DataMasterController::class, 'ruang_perkuliahan_store'])->name('fakultas.data-master.ruang-perkuliahan.store');
                    Route::patch('/{ruang_perkuliahan}/update', [App\Http\Controllers\Fakultas\DataMasterController::class, 'ruang_perkuliahan_update'])->name('fakultas.data-master.ruang-perkuliahan.update');
                    Route::delete('/{ruang_perkuliahan}/delete', [App\Http\Controllers\Fakultas\DataMasterController::class, 'ruang_perkuliahan_destroy'])->name('fakultas.data-master.ruang-perkuliahan.delete');
                });
            });

            //ROUTE AKADEMIK
            Route::prefix('data-akademik')->group(function(){
                Route::prefix('kelas-penjadwalan')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan'])->name('fakultas.data-akademik.kelas-penjadwalan');
                    Route::get('/{id_matkul}/detail', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'detail_kelas_penjadwalan'])->name('fakultas.data-akademik.kelas-penjadwalan.detail');
                    Route::get('/{id_maktul}/{id_kelas}/peserta', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'peserta_kelas'])->name('fakultas.data-akademik.kelas-penjadwalan.peserta');

                    Route::get('/{id_kelas}/absensi', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'download_absensi'])->name('fakultas.data-akademik.kelas-penjadwalan.absensi');

                    Route::delete('/{id_matkul}/{id_kelas}/delete', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan_destroy'])->name('fakultas.data-akademik.kelas-penjadwalan.delete');

                    Route::get('/{id_matkul}/{id_kelas}/edit-kelas', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'edit_kelas_penjadwalan'])->name('fakultas.data-akademik.kelas-penjadwalan.edit');
                    Route::post('/{id_matkul}/{id_kelas}/update', [App\Http\Controllers\Fakultas\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan_update'])->name('fakultas.data-akademik.kelas-penjadwalan.update');

                });

                Route::prefix('krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\KRSController::class, 'krs'])->name('fakultas.data-akademik.krs');
                    Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\KRSController::class, 'data'])->name('fakultas.data-akademik.krs.data');
                    Route::get('/approve', [App\Http\Controllers\Fakultas\Akademik\KRSController::class, 'approve'])->name('fakultas.data-akademik.krs.approve');
                });

                Route::prefix('khs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'khs'])->name('fakultas.data-akademik.khs');
                    Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'data'])->name('fakultas.data-akademik.khs.data');
                    Route::get('/download', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'download'])->name('fakultas.data-akademik.khs.download');

                    Route::prefix('angkatan')->group(function(){
                        Route::get('/', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'khs_angkatan'])->name('fakultas.data-akademik.khs.angkatan');
                        Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'khs_angkatan_data'])->name('fakultas.data-akademik.khs.angkatan.data');
                        Route::get('/download', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'khs_angkatan_download'])->name('fakultas.data-akademik.khs.angkatan.download');
                    });
                    Route::get('/under-devop', [App\Http\Controllers\Fakultas\Akademik\KHSController::class, 'devop'])->name('fakultas.data-akademik.khs.devop');
                });

                Route::prefix('nilai-usept')->group(function(){
                    // Route::get('/', [App\Http\Controllers\Fakultas\Akademik\NilaiUSEPTController::class, 'nilai_usept'])->name('fakultas.data-akademik.nilai-usept.devop');
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\NilaiUSEPTController::class, 'index'])->name('fakultas.data-akademik.nilai-usept');
                    // Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\NilaiUSEPTController::class, 'data'])->name('fakultas.data-akademik.nilai-usept.data');
                    Route::Get('/get-nilai-usept', [App\Http\Controllers\Fakultas\Akademik\NilaiUSEPTController::class, 'data'])->name('fakultas.data-akademik.nilai-usept.get');
                });

                Route::prefix('tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'index'])->name('fakultas.data-akademik.tugas-akhir');
                    Route::post('/approve-pembimbing/{aktivitasMahasiswa}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'approve_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.approve-pembimbing');
                    Route::get('/edit-detail/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'ubah_detail_tugas_akhir'])->name('fakultas.data-akademik.tugas-akhir.edit-detail');
                    Route::post('/update-detail/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'update_detail_tugas_akhir'])->name('fakultas.data-akademik.tugas-akhir.update-detail');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'get_dosen'])->name('fakultas.data-akademik.tugas-akhir.get-dosen');
                    Route::get('/tambah-dosen/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'tambah_dosen_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.tambah-dosen');
                    Route::post('/store-dosen/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'store_dosen_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.store-dosen');
                    Route::get('/edit-dosen/{bimbing}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'edit_dosen_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.edit-dosen');
                    Route::post('/update-dosen/{bimbing}/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'update_dosen_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.update-dosen');
                    Route::delete('/delete-dosen/{bimbing}', [App\Http\Controllers\Fakultas\Akademik\TugasAkhirController::class, 'delete_dosen_pembimbing'])->name('fakultas.data-akademik.tugas-akhir.delete-dosen');
                });

                Route::prefix('non-tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'index'])->name('fakultas.data-akademik.non-tugas-akhir');
                    Route::get('/mahasiswa-data', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'non_tugas_akhir_data'])->name('fakultas.data-akademik.non-tugas-akhir.data');
                    Route::post('/approve-pembimbing/{aktivitasMahasiswa}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'approve_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.approve-pembimbing');
                    Route::get('/edit-detail/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'ubah_detail_non_tugas_akhir'])->name('fakultas.data-akademik.non-tugas-akhir.edit-detail');
                    Route::post('/update-detail/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'update_detail_non_tugas_akhir'])->name('fakultas.data-akademik.non-tugas-akhir.update-detail');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'get_dosen'])->name('fakultas.data-akademik.non-tugas-akhir.get-dosen');
                    Route::get('/tambah-dosen/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'tambah_dosen_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.tambah-dosen');
                    Route::post('/store-dosen/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'store_dosen_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.store-dosen');
                    Route::get('/edit-dosen/{bimbing}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'edit_dosen_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.edit-dosen');
                    Route::post('/update-dosen/{bimbing}/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'update_dosen_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.update-dosen');
                    Route::delete('/delete-dosen/{bimbing}', [App\Http\Controllers\Fakultas\Akademik\AktivitasNonTAController::class, 'delete_dosen_pembimbing'])->name('fakultas.data-akademik.non-tugas-akhir.delete-dosen');
                });

                Route::prefix('sidang-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\SidangMahasiswaController::class, 'index'])->name('fakultas.data-akademik.sidang-mahasiswa');
                    Route::get('/detail/{aktivitas}', [App\Http\Controllers\Fakultas\Akademik\SidangMahasiswaController::class, 'detail_sidang'])->name('fakultas.data-akademik.sidang-mahasiswa.detail');
                });

                // Route::get('/yudisium-mahasiswa', [App\Http\Controllers\Fakultas\Akademik\YudisiumMahasiswaController::class, 'yudisium_mahasiswa'])->name('fakultas.data-akademik.yudisium-mahasiswa');

                Route::prefix('transkrip-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\TranskripController::class, 'index'])->name('fakultas.data-akademik.transkrip-nilai');
                    Route::Get('/get-transkrip-nilai', [App\Http\Controllers\Fakultas\Akademik\TranskripController::class, 'data'])->name('fakultas.data-akademik.transkrip-nilai.get');
                    Route::get('/download', [App\Http\Controllers\Fakultas\Akademik\TranskripController::class, 'download'])->name('fakultas.data-akademik.transkrip-nilai.download');
                });
            });

            //ROUTE PRESTASI
            Route::prefix('data-prestasi')->group(function () {
                Route::prefix('prestasi-belmawa')->group(function () {
                    Route::get('/', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'belmawa_index'])->name('fakultas.data-prestasi.belmawa.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'belmawa_approve'])->name('fakultas.data-prestasi.belmawa.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'belmawa_decline'])->name('fakultas.data-prestasi.belmawa.decline');
                });
                Route::prefix('prestasi-mandiri')->group(function () {
                    Route::get('/', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'mandiri_index'])->name('fakultas.data-prestasi.mandiri.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'mandiri_approve'])->name('fakultas.data-prestasi.mandiri.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\Fakultas\PrestasiMahasiswaController::class, 'mandiri_decline'])->name('fakultas.data-prestasi.mandiri.decline');
                });
            });

            //ROUTE MONITORING

            Route::prefix('monitoring')->group(function(){
                Route::get('/entry-nilai', [App\Http\Controllers\Fakultas\MonitoringController::class, 'monitoring_nilai'])->name('fakultas.monitoring.entry-nilai');
                Route::get('/pengajaran-dosen', [App\Http\Controllers\Fakultas\MonitoringController::class, 'monitoring_pengajaran'])->name('fakultas.monitoring.pengajaran-dosen');

                Route::prefix('pengisian-krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\MonitoringController::class, 'pengisian_krs'])->name('fakultas.monitoring.pengisian-krs');
                    Route::get('/detail-mahasiswa-aktif/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_mahasiswa_aktif'])->name('fakultas.monitoring.pengisian-krs.detail-mahasiswa-aktif');
                    Route::get('/detail-aktif-min-tujuh/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_aktif_min_tujuh'])->name('fakultas.monitoring.pengisian-krs.detail-aktif-min-tujuh');
                    Route::get('/detail-isi-krs/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_isi_krs'])->name('fakultas.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/detail-approved-krs/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_approved_krs'])->name('fakultas.monitoring.pengisian-krs.detail-approved-krs');
                    Route::get('/detail-not-approved-krs/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_not_approved_krs'])->name('fakultas.monitoring.pengisian-krs.detail-not-approved-krs');
                    Route::get('/tidak-isi-krs/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'tidak_isi_krs'])->name('fakultas.monitoring.pengisian-krs.tidak-isi-krs');
                    Route::get('/mahasiswa-up-tujuh/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'mahasiswa_up_tujuh'])->name('fakultas.monitoring.pengisian-krs.mahasiswa-up-tujuh');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\MonitoringController::class, 'lulus_do'])->name('fakultas.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\Fakultas\MonitoringController::class, 'lulus_do_data'])->name('fakultas.monitoring.lulus-do.data');
                });

                Route::prefix('pengisian-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\MonitoringController::class, 'pengisian_nilai'])->name('fakultas.monitoring.pengisian-nilai');
                    Route::get('/detail/{mode}/{dosen}/{prodi}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'pengisian_nilai_detail'])->name('fakultas.monitoring.pengisian-nilai.detail');
                    Route::get('/get-data', [App\Http\Controllers\Fakultas\MonitoringController::class, 'pengisian_nilai_data'])->name('fakultas.monitoring.pengisian-nilai.data');
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\MonitoringController::class, 'status_mahasiswa'])->name('fakultas.monitoring.status-mahasiswa');
                    Route::get('/detail-total/{semester}/{status}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_total_status_mahasiswa'])->name('fakultas.monitoring.status-mahasiswa.detail-total');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'detail_prodi_status_mahasiswa'])->name('fakultas.monitoring.status-mahasiswa.detail-prodi');
                });

                Route::prefix('status-ukt')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\MonitoringController::class, 'status_ukt'])->name('fakultas.monitoring.status-ukt');
                    Route::get('/data', [App\Http\Controllers\Fakultas\MonitoringController::class, 'status_ukt_data'])->name('fakultas.monitoring.status-ukt.data');
                    Route::get('/get-prodi/{fakultas_id}', [App\Http\Controllers\Fakultas\MonitoringController::class, 'getProdi'])->name('fakultas.monitoring.status-ukt.getProdi');
                });
            });

            //ROUTE LAIN-LAIN
            Route::prefix('beasiswa')->group(function(){
                Route::get('/', [App\Http\Controllers\Fakultas\LainLain\BeasiswaController::class, 'index'])->name('fakultas.beasiswa');
                Route::get('/data', [App\Http\Controllers\Fakultas\LainLain\BeasiswaController::class, 'data'])->name('fakultas.beasiswa.data');
            });

            Route::prefix('pengajuan-cuti')->group(function(){
                Route::get('/', [App\Http\Controllers\Fakultas\LainLain\CutiController::class, 'index'])->name('fakultas.pengajuan-cuti.index');
                Route::post('/approve/{cuti}', [App\Http\Controllers\Fakultas\LainLain\CutiController::class, 'cuti_approve'])->name('fakultas.pengajuan-cuti.approve');
                Route::post('/decline/{cuti}', [App\Http\Controllers\Fakultas\LainLain\CutiController::class, 'pembatalan_cuti'])->name('fakultas.pengajuan-cuti.decline');
            });

            Route::prefix('penundaan-bayar')->group(function(){
                Route::get('/', [App\Http\Controllers\Fakultas\LainLain\PenundaanBayarController::class, 'index'])->name('fakultas.penundaan-bayar.index');
                Route::post('/approve/{id}', [App\Http\Controllers\Fakultas\LainLain\PenundaanBayarController::class, 'approve'])->name('fakultas.penundaan-bayar.approve');
                Route::post('/decline/{id}', [App\Http\Controllers\Fakultas\LainLain\PenundaanBayarController::class, 'decline'])->name('fakultas.penundaan-bayar.decline');
            });

            

            Route::prefix('yudisium')->group(function () {
                // Route::get('/', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'index'])->name('fakultas.yudisium.index');
                Route::get('/', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'index'])->name('fakultas.yudisium.index');
                Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'peserta_data'])->name('fakultas.yudisium.peserta.data');
                Route::post('/approve/{id}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'approve'])->name('fakultas.yudisium.peserta.approve');
                // Route::post('/decline/{wisuda}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'decline'])->name('fakultas.yudisium.decline');
                Route::post('/decline/{id}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'decline'])->name('fakultas.yudisium.peserta.decline');
                Route::get('/tambah', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'tambah'])->name('fakultas.yudisium.tambah');
                Route::post('/store', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'store'])->name('fakultas.yudisium.store');
                
                Route::get('/search', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'search'])->name('fakultas.yudisium.search-sk-yudisium');
                Route::post('/upload-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'uploadSkYudisium'])->name('fakultas.yudisium.upload-sk-yudisium');
                Route::put('/edit-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'editSkYudisium'])->name('fakultas.yudisium.edit-sk-yudisium');
                Route::delete('/hapus-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'deleteSkYudisium'])->name('fakultas.yudisium.hapus-sk-yudisium');

                Route::get('/khs', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'khs_index'])->name('fakultas.yudisium.khs-index');   
                Route::get('/khs-transkrip-data', [App\Http\Controllers\Fakultas\Akademik\YudisiumController::class, 'khs_transkrip_data'])->name('fakultas.yudisium.khs-transkrip-data');                   
                
                // Route::prefix('sk-yudisium')->group(function(){
                //     Route::get('/', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'index'])->name('fakultas.yudisium.sk-yudisium.index');
                //     Route::post('/store', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'store'])->name('fakultas.yudisium.sk-yudisium.store');
                //     Route::put('/update/{id_sk}', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'update'])->name('fakultas.yudisium.sk-yudisium.update');
                //     Route::delete('/delete/{id_sk}', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'destroy'])->name('fakultas.yudisium.sk-yudisium.delete');
                // });
            });

            

            Route::prefix('wisuda')->group(function () {
                // Route::get('/', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'index'])->name('fakultas.wisuda.index');
                Route::get('/', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'index'])->name('fakultas.wisuda.index');
                Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'peserta_data'])->name('fakultas.wisuda.peserta.data');
                // Route::post('/approve/{id}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'approve'])->name('fakultas.wisuda.peserta.approve');
                // Route::post('/decline/{wisuda}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'decline'])->name('fakultas.wisuda.decline');
                // Route::post('/decline/{id}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'decline'])->name('fakultas.wisuda.peserta.decline');
                // Route::get('/tambah', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'tambah'])->name('fakultas.wisuda.tambah');
                // Route::post('/store', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'store'])->name('fakultas.wisuda.store');
                
                // Route::get('/search', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'search'])->name('fakultas.wisuda.search-sk-yudisium');
                // Route::post('/upload-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'uploadSkYudisium'])->name('fakultas.wisuda.upload-sk-yudisium');
                // Route::put('/edit-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'editSkYudisium'])->name('fakultas.wisuda.edit-sk-yudisium');
                // Route::delete('/hapus-sk-yudisium/{id}', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'deleteSkYudisium'])->name('fakultas.wisuda.hapus-sk-yudisium');

                // Route::get('/khs', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'khs_index'])->name('fakultas.wisuda.khs-index');   
                // Route::get('/khs-transkrip-data', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'khs_transkrip_data'])->name('fakultas.wisuda.khs-transkrip-data');                   
                
                // Route::prefix('sk-yudisium')->group(function(){
                //     Route::get('/', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'index'])->name('fakultas.wisuda.sk-yudisium.index');
                //     Route::post('/store', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'store'])->name('fakultas.wisuda.sk-yudisium.store');
                //     Route::put('/update/{id_sk}', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'update'])->name('fakultas.wisuda.sk-yudisium.update');
                //     Route::delete('/delete/{id_sk}', [App\Http\Controllers\Fakultas\Akademik\SKYudisiumController::class, 'destroy'])->name('fakultas.wisuda.sk-yudisium.delete');
                // });

                //Route for SKPI
                Route::prefix('skpi')->group(function(){
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'index'])->name('fakultas.skpi.data.index');
                    Route::get('/data', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'skpi_data'])->name('fakultas.skpi.data.get-data');
                    
                    Route::get('/', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'index'])->name('fakultas.skpi.data.index');
                    Route::get('/detail/{id}', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'detail_skpi_mahasiswa'])->name('fakultas.skpi.data.detail');
                    Route::post('/approve/{id}', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'approve_skpi'])->name('fakultas.skpi.data.approve');
                    Route::post('/decline/{id}', [App\Http\Controllers\Fakultas\Akademik\SKPIController::class, 'decline_skpi'])->name('fakultas.skpi.data.decline');
                });
            });

            //ROUTE BANTUAN
            Route::prefix('bantuan')->group(function () {
                Route::get('/ganti-password', [App\Http\Controllers\Fakultas\Bantuan\GantiPasswordController::class, 'ganti_password'])->name('fakultas.bantuan.ganti-password');
                Route::post('/proses-ganti-password', [App\Http\Controllers\Fakultas\Bantuan\GantiPasswordController::class, 'proses_ganti_password'])->name('fakultas.bantuan.proses-ganti-password');
            });
        });
    });
    // ROUTE FAKULTAS END

    // ROUTE PRODI START
    Route::group(['middleware' => ['role:prodi']], function() {
        Route::get('/prodi', [App\Http\Controllers\Prodi\DashboardController::class, 'index'])->name('prodi');
        Route::prefix('prodi')->group(function() {
            //Route for Data Master
            Route::prefix('data-master')->group(function(){
                Route::prefix('dosen')->group(function(){
                    Route::get('/daftar', [App\Http\Controllers\Prodi\DataMasterController::class, 'dosen'])->name('prodi.data-master.dosen.index');
                    Route::get('/gelar', [App\Http\Controllers\Prodi\DataMasterController::class, 'gelar_dosen'])->name('prodi.data-master.dosen.gelar');
                    Route::post('/store', [App\Http\Controllers\Prodi\DataMasterController::class, 'gelar_dosen_store'])->name('prodi.data-master.dosen.gelar.store');
                });

                Route::prefix('mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'mahasiswa'])->name('prodi.data-master.mahasiswa');
                    Route::get('/mahasiswa-data', [App\Http\Controllers\Prodi\DataMasterController::class, 'mahasiswa_data'])->name('prodi.data-master.mahasiswa.data');
                    Route::post('/set-pa/{mahasiswa}', [App\Http\Controllers\Prodi\DataMasterController::class, 'set_pa'])->name('prodi.data-master.mahasiswa.set-pa');
                    Route::post('/set-kurikulum/{mahasiswa}', [App\Http\Controllers\Prodi\DataMasterController::class, 'set_kurikulum'])->name('prodi.data-master.mahasiswa.set-kurikulum');
                    Route::post('/set-kurikulum-angkatan', [App\Http\Controllers\Prodi\DataMasterController::class, 'set_kurikulum_angkatan'])->name('prodi.data-master.mahasiswa.set-kurikulum-angkatan');
                    Route::get('/nilai-usept/{mahasiswa}', [App\Http\Controllers\Prodi\DataMasterController::class, 'histori_nilai_usept'])->name('prodi.data-master.mahasiswa.nilai-usept');
                });

                Route::prefix('mata-kuliah')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'matkul'])->name('prodi.data-master.mata-kuliah');
                    Route::get('/{kurikulum}/{matkul}/tambah-prasyarat', [App\Http\Controllers\Prodi\DataMasterController::class, 'tambah_prasyarat'])->name('prodi.data-master.mata-kuliah.tambah-prasyarat');
                    Route::post('/{matkul}/store-prasyarat', [App\Http\Controllers\Prodi\DataMasterController::class, 'tambah_prasyarat_store'])->name('prodi.data-master.mata-kuliah.store-prasyarat');
                    Route::delete('/{matkul}/delete-prasyarat', [App\Http\Controllers\Prodi\DataMasterController::class, 'hapus_prasyarat'])->name('prodi.data-master.mata-kuliah.delete-prasyarat');
                    Route::get('/{matkul}/lihat-rps', [App\Http\Controllers\Prodi\DataMasterController::class, 'lihat_rps'])->name('prodi.data-master.mata-kuliah.lihat-rps');
                    Route::post('/{matkul}/approved-all', [App\Http\Controllers\Prodi\DataMasterController::class, 'approved_rps'])->name('prodi.data-master.mata-kuliah.approved-all');

                    Route::post('/edit-nama/{matkul}', [App\Http\Controllers\Prodi\DataMasterController::class, 'edit_nama_english_store'])->name('prodi.data-master.mata-kuliah.edit-nama');
                });

                Route::prefix('matkul-merdeka')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'matkul_merdeka'])->name('prodi.data-master.matkul-merdeka');
                    Route::post('/store', [App\Http\Controllers\Prodi\DataMasterController::class, 'matkul_merdeka_store'])->name('prodi.data-master.matkul-merdeka.store');
                    Route::delete('/{matkul_merdeka}/delete', [App\Http\Controllers\Prodi\DataMasterController::class, 'matkul_merdeka_destroy'])->name('prodi.data-master.matkul-merdeka.delete');
                });

                //Ruang Perkuliahan
                Route::prefix('ruang-perkuliahan')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'ruang_perkuliahan'])->name('prodi.data-master.ruang-perkuliahan');
                    Route::post('/store', [App\Http\Controllers\Prodi\DataMasterController::class, 'ruang_perkuliahan_store'])->name('prodi.data-master.ruang-perkuliahan.store');
                    Route::patch('/{ruang_perkuliahan}/update', [App\Http\Controllers\Prodi\DataMasterController::class, 'ruang_perkuliahan_update'])->name('prodi.data-master.ruang-perkuliahan.update');
                    Route::delete('/{ruang_perkuliahan}/delete', [App\Http\Controllers\Prodi\DataMasterController::class, 'ruang_perkuliahan_destroy'])->name('prodi.data-master.ruang-perkuliahan.delete');
                });

                Route::prefix('kurikulum')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'kurikulum'])->name('prodi.data-master.kurikulum');
                    Route::get('/detail/{kurikulum}', [App\Http\Controllers\Prodi\DataMasterController::class, 'detail_kurikulum'])->name('prodi.data-master.kurikulum.detail');                    
                });

                Route::prefix('cpl')->group(function () {
                    Route::get('/kurikulum', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'list_kurikulum'])->name('prodi.data-master.cpl.index-kurikulum');
                    
                    Route::get('get-last-kode', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'getLastKode'])->name('prodi.data-master.cpl.get-last-kode');
                    Route::get('/', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'index'])->name('prodi.data-master.cpl.index');
                    Route::post('/store', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'store'])->name('prodi.data-master.cpl.store');
                    Route::get('/{id}', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'show'])->name('prodi.data-master.cpl.show');
                    Route::put('/{id}', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'update'])->name('prodi.data-master.cpl.update');
                    Route::delete('/{id}', [App\Http\Controllers\Prodi\CPLKurikulumController::class, 'destroy'])->name('prodi.data-master.cpl.delete');                   
                });

                Route::prefix('detail-prodi')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\DataMasterController::class, 'detail_prodi'])->name('prodi.data-master.detail-prodi');

                    //Data Nama Bahasa Inggris Prodi
                    Route::post('/prodi-inggris/store', [App\Http\Controllers\Prodi\DataMasterController::class, 'prodi_inggris_store'])->name('prodi.data-master.detail-prodi.prodi-inggris.store');


                    //Data BKU Program Studi
                    Route::post('/tambah-bku/store', [App\Http\Controllers\Prodi\DataMasterController::class, 'store_bku'])->name('prodi.data-master.detail-prodi.store-bku');
                    Route::post('/update-bku/{bku_prodi}', [App\Http\Controllers\Prodi\DataMasterController::class, 'update_bku'])->name('prodi.data-master.detail-prodi.update-bku');
                    Route::delete('/delete-bku/{bku_prodi}', [App\Http\Controllers\Prodi\DataMasterController::class, 'destroy_bku'])->name('prodi.data-master.detail-prodi.delete-bku');
                    Route::post('/setting-bku', [App\Http\Controllers\Prodi\DataMasterController::class, 'setting_bku'])->name('prodi.data-master.detail-prodi.setting-bku');
                    Route::post('/setting-peminatan', [App\Http\Controllers\Prodi\DataMasterController::class, 'setting_peminatan'])->name('prodi.data-master.detail-prodi.setting-peminatan');
                });
            });

            //Route for Data Akademik
            Route::prefix('data-akademik')->group(function(){
                //Kelas Penjadwalan
                Route::prefix('kelas-penjadwalan')->group(function(){

                    Route::prefix('kuisioner')->group(function(){
                        Route::get('/{id_matkul}/{semester}', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kuisioner_matkul'])->name('prodi.data-akademik.kelas-penjadwalan.kuisioner-matkul');
                    });

                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan'])->name('prodi.data-akademik.kelas-penjadwalan');
                    Route::get('/{id_matkul}/{semester}/detail', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'detail_kelas_penjadwalan'])->name('prodi.data-akademik.kelas-penjadwalan.detail');
                    Route::get('/{id_maktul}/{id_kelas}/peserta', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'peserta_kelas'])->name('prodi.data-akademik.kelas-penjadwalan.peserta');
                    Route::get('/{id_kelas}/kuisioner', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kuisioner_kelas'])->name('prodi.data-akademik.kelas-penjadwalan.kuisioner');

                    Route::get('/{id_kelas}/absensi', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'download_absensi'])->name('prodi.data-akademik.kelas-penjadwalan.absensi');
                    // Route::get('/get-mata-kuliah', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'get_matkul'])->name('prodi.data-akademik.kelas-penjadwalan.get-matkul');
                    Route::get('/{id_matkul}/{semester}/tambah', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'tambah_kelas_penjadwalan'])->name('prodi.data-akademik.kelas-penjadwalan.tambah');
                    Route::post('/{id_matkul}/{semester}/store', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan_store'])->name('prodi.data-akademik.kelas-penjadwalan.store');

                    Route::delete('/{id_matkul}/{id_kelas}/delete', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan_destroy'])->name('prodi.data-akademik.kelas-penjadwalan.delete');

                    Route::get('/{id_matkul}/{nama_kelas_kuliah}/dosen-pengajar', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'dosen_pengajar_kelas'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar');
                    Route::get('/{id_kelas}/manajemen-dosen-pengajar', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'manajemen_dosen_pengajar_kelas'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.manajemen');
                    Route::get('/edit-dosen/{id}', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'edit_dosen_pengajar'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.edit');
                    Route::post('/update-dosen/{id}', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'update_dosen_pengajar'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.update');
                    Route::delete('/dp/delete/{id}', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'dosen_pengajar_destroy'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.destroy');

                    Route::get('/{id_matkul}/{id_kelas}/edit-kelas', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'edit_kelas_penjadwalan'])->name('prodi.data-akademik.kelas-penjadwalan.edit');
                    Route::post('/{id_matkul}/{id_kelas}/update', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'kelas_penjadwalan_update'])->name('prodi.data-akademik.kelas-penjadwalan.update');

                });

                //Dosen Pengajar Kelas Kuliah
                Route::get('/get-nama-dosen', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'get_dosen'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.get-dosen');
                Route::get('/get-substansi-kuliah', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'get_substansi'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.get-substansi');
                Route::post('/kelas-penjadwalan/{id_matkul}/{nama_kelas_kuliah}/dosen-pengajar/store', [App\Http\Controllers\Prodi\Akademik\KelasPenjadwalanController::class, 'dosen_pengajar_store'])->name('prodi.data-akademik.kelas-penjadwalan.dosen-pengajar.store');

                Route::prefix('khs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\KHSController::class, 'khs'])->name('prodi.data-akademik.khs');
                    Route::get('/data', [App\Http\Controllers\Prodi\Akademik\KHSController::class, 'data'])->name('prodi.data-akademik.khs.data');
                    Route::get('/under_devop', [App\Http\Controllers\Prodi\Akademik\KHSController::class, 'devop'])->name('prodi.data-akademik.khs.devop');
                });

                // Route::get('', [App\Http\Controllers\Prodi\Akademik\KRSController::class, 'krs'])->name('prodi.data-akademik.krs');
                Route::get('/sidang-mahasiswa', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'sidang_mahasiswa'])->name('prodi.data-akademik.sidang-mahasiswa');
                Route::get('/transkrip-mahasiswa', [App\Http\Controllers\Prodi\Akademik\TranskripMahasiswaController::class, 'transkrip_mahasiswa'])->name('prodi.data-akademik.transkrip-mahasiswa');
                // Route::get('/yudisium-mahasiswa', [App\Http\Controllers\Prodi\Akademik\YudisiumMahasiswaController::class, 'yudisium_mahasiswa'])->name('prodi.data-akademik.yudisium-mahasiswa');


                Route::get('/khs', [App\Http\Controllers\Prodi\Akademik\KHSController::class, 'khs'])->name('prodi.data-akademik.khs');
                Route::prefix('krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\KRSController::class, 'krs'])->name('prodi.data-akademik.krs');
                    Route::get('/data', [App\Http\Controllers\Prodi\Akademik\KRSController::class, 'data'])->name('prodi.data-akademik.krs.data');
                    Route::get('/approve', [App\Http\Controllers\Prodi\Akademik\KRSController::class, 'approve'])->name('prodi.data-akademik.krs.approve');
                });

                Route::prefix('sidang-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'index'])->name('prodi.data-akademik.sidang-mahasiswa');
                    Route::post('/approve-penguji/{aktivitasMahasiswa}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'approve_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.approve-penguji');
                    Route::get('/edit-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'ubah_detail_sidang'])->name('prodi.data-akademik.sidang-mahasiswa.edit-detail');
                    Route::post('/update-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'update_detail_sidang'])->name('prodi.data-akademik.sidang-mahasiswa.update-detail');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'get_dosen'])->name('prodi.data-akademik.sidang-mahasiswa.get-dosen');
                    Route::get('/tambah-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'tambah_dosen_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.tambah-dosen');
                    Route::post('/store-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'store_dosen_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.store-dosen');
                    Route::get('/edit-dosen/{uji}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'edit_dosen_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.edit-dosen');
                    Route::post('/update-dosen/{uji}/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'update_dosen_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.update-dosen');
                    Route::delete('/delete-dosen/{uji}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'delete_dosen_penguji'])->name('prodi.data-akademik.sidang-mahasiswa.delete-dosen');
                    Route::get('/detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'detail_sidang'])->name('prodi.data-akademik.sidang-mahasiswa.detail');
                    Route::post('/approve-hasil-sidang/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'approve_hasil_sidang'])->name('prodi.data-akademik.sidang-mahasiswa.approve-hasil-sidang');
                    Route::post('/decline-sidang/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\SidangMahasiswaController::class, 'decline_sidang'])->name('prodi.data-akademik.sidang-mahasiswa.decline-sidang');
                });

                Route::prefix('tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'index'])->name('prodi.data-akademik.tugas-akhir');
                    Route::post('/approve-pembimbing/{aktivitasMahasiswa}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'approve_pembimbing'])->name('prodi.data-akademik.tugas-akhir.approve-pembimbing');
                    Route::get('/edit-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'ubah_detail_tugas_akhir'])->name('prodi.data-akademik.tugas-akhir.edit-detail');
                    Route::post('/update-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'update_detail_tugas_akhir'])->name('prodi.data-akademik.tugas-akhir.update-detail');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'get_dosen'])->name('prodi.data-akademik.tugas-akhir.get-dosen');
                    Route::get('/tambah-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'tambah_dosen_pembimbing'])->name('prodi.data-akademik.tugas-akhir.tambah-dosen');
                    Route::post('/store-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'store_dosen_pembimbing'])->name('prodi.data-akademik.tugas-akhir.store-dosen');
                    Route::get('/edit-dosen/{bimbing}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'edit_dosen_pembimbing'])->name('prodi.data-akademik.tugas-akhir.edit-dosen');
                    Route::post('/update-dosen/{bimbing}/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'update_dosen_pembimbing'])->name('prodi.data-akademik.tugas-akhir.update-dosen');
                    Route::delete('/delete-dosen/{bimbing}', [App\Http\Controllers\Prodi\Akademik\TugasAkhirController::class, 'delete_dosen_pembimbing'])->name('prodi.data-akademik.tugas-akhir.delete-dosen');
                });

                Route::prefix('non-tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'index'])->name('prodi.data-akademik.non-tugas-akhir');
                    Route::post('/approve-pembimbing/{aktivitasMahasiswa}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'approve_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.approve-pembimbing');
                    Route::get('/edit-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'ubah_detail_non_tugas_akhir'])->name('prodi.data-akademik.non-tugas-akhir.edit-detail');
                    Route::post('/update-detail/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'update_detail_non_tugas_akhir'])->name('prodi.data-akademik.non-tugas-akhir.update-detail');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'get_dosen'])->name('prodi.data-akademik.non-tugas-akhir.get-dosen');
                    Route::get('/tambah-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'tambah_dosen_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.tambah-dosen');
                    Route::post('/store-dosen/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'store_dosen_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.store-dosen');
                    Route::get('/edit-dosen/{bimbing}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'edit_dosen_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.edit-dosen');
                    Route::post('/update-dosen/{bimbing}/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'update_dosen_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.update-dosen');
                    Route::delete('/delete-dosen/{bimbing}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'delete_dosen_pembimbing'])->name('prodi.data-akademik.non-tugas-akhir.delete-dosen');

                    Route::prefix('nilai-konversi')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'nilai_konversi'])->name('prodi.data-akademik.non-tugas-akhir.nilai-konversi');
                        Route::post('/store/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'store_nilai_konversi'])->name('prodi.data-akademik.non-tugas-akhir.nilai-konversi.store');
                        Route::delete('/delete/{konversi}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'delete_nilai_konversi'])->name('prodi.data-akademik.non-tugas-akhir.nilai-konversi.delete');
                    });

                    Route::prefix('nilai-transfer')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'nilai_transfer'])->name('prodi.data-akademik.non-tugas-akhir.nilai-transfer');
                        Route::post('/store/{aktivitas}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'store_nilai_transfer'])->name('prodi.data-akademik.non-tugas-akhir.nilai-transfer.store');
                        Route::delete('/delete/{transfer}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'delete_nilai_transfer'])->name('prodi.data-akademik.non-tugas-akhir.nilai-transfer.delete');
                    });

                    Route::get('/get-matkul/{nim}', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'get_matkul'])->name('prodi.data-akademik.non-tugas-akhir.get-matkul');
                    Route::get('/get-all-pt', [App\Http\Controllers\Prodi\Akademik\AktivitasNonTAController::class, 'get_all_pt'])->name('prodi.data-akademik.non-tugas-akhir.get-all-pt');
                });

                //Nilai Transfer Pendidikan
                Route::prefix('nilai-transfer-rpl')->group(function(){
                        Route::get('/', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'index'])->name('prodi.data-akademik.nilai-transfer-rpl');
                        Route::get('/input/{id_reg}', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'nilai_transfer'])->name('prodi.data-akademik.nilai-transfer-rpl.input');
                        Route::post('/store/{id_reg}', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'store_nilai_transfer'])->name('prodi.data-akademik.nilai-transfer-rpl.store');
                        Route::delete('/delete/{transfer}', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'delete_nilai_transfer'])->name('prodi.data-akademik.nilai-transfer-rpl.delete');
                        Route::get('/get-matkul/{nim}', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'get_matkul'])->name('prodi.data-akademik.nilai-transfer-rpl.get-matkul');
                    Route::get('/get-all-pt', [App\Http\Controllers\Prodi\Akademik\NilaiTransferController::class, 'get_all_pt'])->name('prodi.data-akademik.nilai-transfer-rpl.get-all-pt');
                });
            });

            //Route Prestasi Mahasiswa Akun Prodi
            Route::prefix('data-prestasi')->group(function () {
                Route::prefix('prestasi-belmawa')->group(function () {
                    Route::get('/', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'belmawa_index'])->name('prodi.data-prestasi.belmawa.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'belmawa_approve'])->name('prodi.data-prestasi.belmawa.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'belmawa_decline'])->name('prodi.data-prestasi.belmawa.decline');
                });
                Route::prefix('prestasi-mandiri')->group(function () {
                    Route::get('/', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'mandiri_index'])->name('prodi.data-prestasi.mandiri.index');
                    Route::post('/{id}/approve', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'mandiri_approve'])->name('prodi.data-prestasi.mandiri.approve');
                    Route::post('/{id}/decline', [App\Http\Controllers\Prodi\PrestasiMahasiswaController::class, 'mandiri_decline'])->name('prodi.data-prestasi.mandiri.decline');
                });
            });

            //Route for Data Aktivitas
            Route::prefix('data-aktivitas')->group(function(){
                //Route for Data Aktivitas Mahasiswa
                Route::prefix('aktivitas-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'index'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.index');
                    Route::get('/tambah', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'create'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.create');
                    Route::get('/get-nama-mk', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'get_mk_konversi'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.get_mk');
                    Route::get('/get-mata-kuliah/{id_kurikulum}', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'getMataKuliah'])->name('get-mata-kuliah');
                    Route::post('/store', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'store'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.store');
                    Route::get('/aktivitas-mahasiswa/ubah/{rencana_ajar}', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'edit'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.ubah');
                    Route::post('/aktivitas-mahasiswa/update/{rencana_ajar}', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'update'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.update');
                    Route::delete('/delete/{id}', [App\Http\Controllers\Prodi\Akademik\AktivitasMahasiswaKonversiController::class, 'delete'])->name('prodi.data-aktivitas.aktivitas-mahasiswa.delete');
                });


                Route::prefix('aktivitas-pa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Aktivitas\AktivitasMahasiswaController::class, 'aktivitas_pa'])->name('prodi.data-aktivitas.aktivitas-pa');
                    Route::post('/update/{id}', [App\Http\Controllers\Prodi\Aktivitas\AktivitasMahasiswaController::class, 'aktivitas_pa_update'])->name('prodi.data-aktivitas.aktivitas-pa.update');
                    Route::get('/anggota/{id}', [App\Http\Controllers\Prodi\Aktivitas\AktivitasMahasiswaController::class, 'anggota_pa'])->name('prodi.data-aktivitas.aktivitas-pa.anggota');
                });
            });

            //Route for Lulusan
            Route::prefix('data-lulusan')->group(function(){
                Route::get('/', [App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'index'])->name('prodi.data-lulusan.index');
                Route::post('/prodi/wisuda/peserta/update-foto',[App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'update_foto'])->name('prodi.data-lulusan.update-foto');

                Route::get('/detail/{id}', [App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'detail_mahasiswa'])->name('prodi.data-lulusan.detail');
                Route::post('/update/{id}', [App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'update_detail_mahasiswa'])->name('prodi.data-lulusan.detail.update');
                Route::post('/approved-ajuan/{id}', [App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'approved_ajuan'])->name('prodi.data-lulusan.approved');
                Route::post('/decline-ajuan/{id}', [App\Http\Controllers\Prodi\Lulusan\MahasiswaEligibleController::class, 'decline_ajuan'])->name('prodi.data-lulusan.decline');

                Route::prefix('wisuda')->group(function () {
                    // Route::get('/', [App\Http\Controllers\Fakultas\Akademik\WisudaController::class, 'index'])->name('fakultas.wisuda.index');
                    Route::get('/', [App\Http\Controllers\Prodi\Lulusan\WisudaController::class, 'index'])->name('prodi.data-lulusan.wisuda.index');
                    Route::get('/data', [App\Http\Controllers\Prodi\Lulusan\WisudaController::class, 'peserta_data'])->name('prodi.data-lulusan.wisuda.peserta.data');
                    Route::post('/update-judul-eng', [App\Http\Controllers\Prodi\Lulusan\WisudaController::class, 'updateJudulEng'])->name('prodi.data-lulusan.wisuda.update-judul-eng');
                });
            });

            //Route for Lulusan
            Route::prefix('data-skpi')->group(function(){
                Route::get('/', [App\Http\Controllers\Prodi\Lulusan\SKPIController::class, 'index'])->name('prodi.data-skpi.index');
                Route::get('/detail/{id}', [App\Http\Controllers\Prodi\Lulusan\SKPIController::class, 'detail_skpi_mahasiswa'])->name('prodi.data-skpi.detail');
                Route::put('/approved-skpi/{id}', [App\Http\Controllers\Prodi\Lulusan\SKPIController::class, 'approved_ajuan'])->name('prodi.data-skpi.approve');
                Route::post('/decline-skpi/{id}', [App\Http\Controllers\Prodi\Lulusan\SKPIController::class, 'decline_ajuan'])->name('prodi.data-skpi.decline');
            });

            //Route for Report
            Route::prefix('report')->group(function(){

                Route::get('/cuti-mahasiswa', [App\Http\Controllers\Prodi\Report\ReportController::class, 'cuti_mahasiswa'])->name('prodi.report.cuti-mahasiswa');
                Route::get('/tunda-bayar', [App\Http\Controllers\Prodi\Report\ReportController::class, 'tunda_bayar'])->name('prodi.report.tunda-bayar');
                Route::get('/aktivitas-penelitian', [App\Http\Controllers\Prodi\Report\ReportController::class, 'aktivitas_penelitian'])->name('prodi.report.aktivitas-penelitian');
                Route::get('/aktivitias-lomba', [App\Http\Controllers\Prodi\Report\ReportController::class, 'aktivitas_lomba'])->name('prodi.report.aktivitas-lomba');
            });

            //Route for Monitoring
            Route::prefix('monitoring')->group(function(){
                Route::prefix('entry-nilai')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'monitoring_nilai'])->name('prodi.monitoring.entry-nilai');
                    Route::get('/detail/{mode}/{dosen}', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'monitoring_nilai_detail'])->name('prodi.monitoring.entry-nilai.detail');
                });

                Route::get('/pengajaran-dosen', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'monitoring_pengajaran'])->name('prodi.monitoring.pengajaran-dosen');

                Route::prefix('/pengisian-krs')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'pengisian_krs'])->name('prodi.monitoring.pengisian-krs');
                    Route::get('/data', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'pengisian_krs_data'])->name('prodi.monitoring.pengisian-krs.data');
                    Route::get('/mahasiswa-aktif', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'mahasiswa_aktif'])->name('prodi.monitoring.pengisian-krs.mahasiswa-aktif');
                    Route::get('/mahasiswa-aktif-min-tujuh', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'mahasiswa_aktif_min_tujuh'])->name('prodi.monitoring.pengisian-krs.mahasiswa-aktif-min-tujuh');
                    Route::get('/detail-isi-krs', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'detail_isi_krs'])->name('prodi.monitoring.pengisian-krs.detail-isi-krs');
                    Route::get('/tidak-isi-krs', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'tidak_isi_krs'])->name('prodi.monitoring.pengisian-krs.tidak-isi-krs');
                    Route::get('/approve-krs', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'approve_krs'])->name('prodi.monitoring.pengisian-krs.approve-krs');
                    Route::get('/non-approve-krs', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'non_approve_krs'])->name('prodi.monitoring.pengisian-krs.non-approve-krs');
                });

                Route::prefix('lulus-do')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'lulus_do'])->name('prodi.monitoring.lulus-do');
                    Route::get('/data', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'lulus_do_data'])->name('prodi.monitoring.lulus-do.data');
                });

                Route::prefix('status-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'status_mahasiswa'])->name('prodi.monitoring.status-mahasiswa');
                    Route::get('/detail-prodi/{id}/{status}', [App\Http\Controllers\Prodi\Monitoring\MonitoringDosenController::class, 'detail_prodi_status_mahasiswa'])->name('prodi.monitoring.status-mahasiswa.detail-prodi');
                });
            });

            //Route Bantuan
            Route::prefix('bantuan')->group(function () {
                Route::get('/ganti-password', [App\Http\Controllers\Prodi\Bantuan\GantiPasswordController::class, 'ganti_password'])->name('prodi.bantuan.ganti-password');
                Route::post('/proses-ganti-password', [App\Http\Controllers\Prodi\Bantuan\GantiPasswordController::class, 'proses_ganti_password'])->name('prodi.bantuan.proses-ganti-password');
            });
        });

    });
    // ROUTE PRODI END

    // ROUTE DOSEN START
    Route::group(['middleware' => ['role:dosen']], function() {
        Route::get('/dosen', [App\Http\Controllers\Dosen\DashboardController::class, 'index'])->name('dosen');
        Route::prefix('dosen')->group(function () {

            Route::prefix('monev')->group(function(){
                Route::prefix('pa-prodi')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\MonevController::class, 'pa_prodi'])->name('dosen.monev.pa-prodi');
                    Route::get('/get-monev', [App\Http\Controllers\Dosen\MonevController::class, 'pa_prodi_get_monev'])->name('dosen.monev.pa-prodi.get-monev');
                    Route::get('/get-anggota-monev', [App\Http\Controllers\Dosen\MonevController::class, 'pa_prodi_get_anggota_monev'])->name('dosen.monev.pa-prodi.get-anggota-monev');
                });

                Route::prefix('karya-ilmiah')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\MonevController::class, 'karya_ilmiah'])->name('dosen.monev.karya-ilmiah');
                    Route::get('/pembimbing-utama/{dosen}/{id_prodi}', [App\Http\Controllers\Dosen\MonevController::class, 'karya_ilmiah_pembimbing_utama'])->name('dosen.monev.karya-ilmiah.pembimbing-utama');
                    Route::get('/pembimbing-pendamping/{dosen}/{id_prodi}', [App\Http\Controllers\Dosen\MonevController::class, 'karya_ilmiah_pembimbing_pendamping'])->name('dosen.monev.karya-ilmiah.pembimbing-pendamping');
                    Route::get('/get-data', [App\Http\Controllers\Dosen\MonevController::class, 'karya_ilmiah_get_data'])->name('dosen.monev.karya-ilmiah.get-data');
                });

                Route::prefix('penguji-sidang')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\MonevController::class, 'penguji_sidang'])->name('dosen.monev.penguji-sidang');
                    Route::get('/data', [App\Http\Controllers\Dosen\MonevController::class, 'penguji_sidang_data'])->name('dosen.monev.penguji-sidang.data');
                    Route::get('/ketua-penguji/{dosen}', [App\Http\Controllers\Dosen\MonevController::class, 'penguji_sidang_ketua'])->name('dosen.monev.penguji-sidang.ketua');
                    Route::get('/anggota-penguji/{dosen}', [App\Http\Controllers\Dosen\MonevController::class, 'penguji_sidang_anggota'])->name('dosen.monev.penguji-sidang.anggota');
                });

            });

            //Route Menu Utama
            Route::prefix('profile-dosen')->group(function () {
                Route::get('/biodata-dosen', [App\Http\Controllers\Dosen\BiodataDosenController::class, 'biodata_dosen'])->name('dosen.profile.biodata');
                // Route::get('/aktivitas-dosen', [App\Http\Controllers\Dosen\AktivitasDosenController::class, 'aktivitas_Dosen'])->name('dosen.profile.aktivitas');
                Route::get('/mengajar-dosen', [App\Http\Controllers\Dosen\MengajarDosenController::class, 'mengajar_dosen'])->name('dosen.profile.mengajar');
                Route::get('/riwayat-pendidikan-dosen', [App\Http\Controllers\Dosen\RiwayatPendidikanDosenController::class, 'riwayat_pendidikan_dosen'])->name('dosen.profile.riwayat_pendidikan');

                Route::prefix('aktivitas-dosen')->group(function () {
                    Route::get('/penelitian-dosen', [App\Http\Controllers\Dosen\AktivitasDosenController::class, 'penelitian_dosen'])->name('dosen.profile.aktivitas.penelitian');
                    Route::get('/publikasi-dosen', [App\Http\Controllers\Dosen\AktivitasDosenController::class, 'publikasi_dosen'])->name('dosen.profile.aktivitas.publikasi');
                    Route::get('/pengabdian-dosen', [App\Http\Controllers\Dosen\AktivitasDosenController::class, 'pengabdian_dosen'])->name('dosen.profile.aktivitas.pengabdian');
                });
            });

            Route::prefix('kalender-akademik')->group(function () {
                Route::get('/', [App\Http\Controllers\Dosen\KalenderAkademikController::class, 'kalender_akademik'])->name('dosen.kalender_akademik');
            });

            Route::prefix('pengumuman')->group(function () {
                Route::get('/', [App\Http\Controllers\Dosen\PengumumanController::class, 'pengumuman'])->name('dosen.pengumuman');
            });

            //Route Perkuliahan
            Route::prefix('perkuliahan')->group(function () {
                Route::prefix('jadwal-kuliah')->group(function () {
                    Route::get('/', [App\Http\Controllers\Dosen\Perkuliahan\JadwalKuliahController::class, 'jadwal_kuliah'])->name('dosen.perkuliahan.jadwal-kuliah');
                    Route::get('/jadwal-kuliah/detail/{kelas}', [App\Http\Controllers\Dosen\Perkuliahan\JadwalKuliahController::class, 'detail_kelas_kuliah'])->name('dosen.perkuliahan.jadwal-kuliah.detail');
                });
                Route::get('/jadwal-bimbingan', [App\Http\Controllers\Dosen\Perkuliahan\JadwalBimbinganController::class, 'jadwal_bimbingan'])->name('dosen.perkuliahan.jadwal-bimbingan');

                //Detail Fitur
                Route::get('/kesediaan-waktu-bimbingan', [App\Http\Controllers\Dosen\Perkuliahan\KesediaanWaktuDosenController::class, 'kesediaan_waktu_bimbingan'])->name('dosen.perkuliahan.kesediaan-waktu-bimbingan');

                Route::prefix('rencana-pembelajaran')->group(function () {
                    Route::get('/', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'rencana_pembelajaran'])->name('dosen.perkuliahan.rencana-pembelajaran');
                    Route::get('/rencana-pembelajaran/detail/{matkul}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'detail_rencana_pembelajaran'])->name('dosen.perkuliahan.rencana-pembelajaran.detail');
                    Route::get('/rencana-pembelajaran/tambah/{matkul}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'tambah_rencana_pembelajaran'])->name('dosen.perkuliahan.rencana-pembelajaran.tambah');
                    Route::post('/rencana-pembelajaran/store/{matkul}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'rencana_pembelajaran_store'])->name('dosen.perkuliahan.rencana-pembelajaran.store');
                    Route::get('/rencana-pembelajaran/ubah/{rencana_ajar}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'ubah_rencana_pembelajaran'])->name('dosen.perkuliahan.rencana-pembelajaran.ubah');
                    Route::post('/rencana-pembelajaran/update/{rencana_ajar}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'rencana_pembelajaran_update'])->name('dosen.perkuliahan.rencana-pembelajaran.update');
                    Route::get('/rencana-pembelajaran/delete/{rencana_ajar}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'rencana_pembelajaran_delete'])->name('dosen.perkuliahan.rencana-pembelajaran.delete');
                    Route::get('/rencana-pembelajaran/ubah-link/{matkul}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'ubah_link_rencana_pembelajaran'])->name('dosen.perkuliahan.rencana-pembelajaran.ubah-link');
                    Route::post('/rencana-pembelajaran/update-link/{matkul}', [App\Http\Controllers\Dosen\Perkuliahan\RencanaPembelajaranController::class, 'rencana_pembelajaran_update_link'])->name('dosen.perkuliahan.rencana-pembelajaran.update-link');
                });
            });

            //Route Penilaian
            Route::prefix('penilaian')->group(function () {
                //Penilaian Perkuliahan Mahasiswa
                Route::get('/penilaian-perkuliahan', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'penilaian_perkuliahan'])->name('dosen.penilaian.penilaian-perkuliahan');
                Route::get('/penilaian-perkuliahan/detail/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'detail_penilaian_perkuliahan'])->name('dosen.penilaian.penilaian-perkuliahan.detail');
                Route::get('/penilaian-perkuliahan/pdf-dpna/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'pdf_dpna'])->name('dosen.penilaian.penilaian-perkuliahan.pdf-dpna');
                //Detail Fitur

                Route::prefix('riwayat-penilaian')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\Penilaian\RiwayatPenilaianController::class, 'index'])->name('dosen.penilaian.riwayat-penilaian');
                    Route::get('/{kelas}', [App\Http\Controllers\Dosen\Penilaian\RiwayatPenilaianController::class, 'detail'])->name('dosen.penilaian.riwayat-penilaian.detail');
                });
                //Komponen Evaluasi
                Route::get('/komponen-evaluasi/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PresentasePenilaianController::class, 'komponen_evaluasi'])->name('dosen.penilaian.komponen-evaluasi');
                Route::post('/komponen-evaluasi/store/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PresentasePenilaianController::class, 'komponen_evaluasi_store'])->name('dosen.penilaian.komponen-evaluasi.store');
                Route::post('/komponen-evaluasi/update/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PresentasePenilaianController::class, 'komponen_evaluasi_update'])->name('dosen.penilaian.komponen-evaluasi.update');
                //Downlaod DPNA
                Route::get('/penilaian-perkuliahan/download-dpna/{kelas}/{prodi}', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'download_dpna'])->name('dosen.penilaian.penilaian-perkuliahan.download-dpna');
                //Upload DPNA
                Route::get('/upload-dpna/{kelas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'upload_dpna'])->name('dosen.penilaian.penilaian-perkuliahan.upload-dpna');
                Route::post('/upload-dpna/store/{kelas}/{matkul}', [App\Http\Controllers\Dosen\Penilaian\PenilaianPerkuliahanController::class, 'upload_dpna_store'])->name('dosen.penilaian.penilaian-perkuliahan.upload-dpna.store');

                //Sidang Mahasiswa
                Route::prefix('sidang-mahasiswa')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'index'])->name('dosen.penilaian.sidang-mahasiswa');
                    Route::post('/approve-penguji/{aktivitas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'approve_penguji'])->name('dosen.penilaian.sidang-mahasiswa.approve-penguji');
                    Route::post('/decline-penguji/{aktivitas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'pembatalan_penguji'])->name('dosen.penilaian.sidang-mahasiswa.decline-penguji');

                    Route::prefix('detail-sidang')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'detail_sidang'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang');
                        Route::get('/{aktivitas}/notulensi', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'notulensi_sidang'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.notulensi');
                        Route::post('/{aktivitas}/notulensi-store', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'notulensi_sidang_store'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.notulensi.store');
                        Route::get('/{aktivitas}/revisi', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'revisi_sidang'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.revisi');
                        Route::post('/{aktivitas}/revisi-store', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'revisi_sidang_store'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.revisi.store');
                        Route::get('/{aktivitas}/penilaian-sidang', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'penilaian_sidang'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.penilaian-sidang');
                        Route::post('/{aktivitas}/penilaian-sidang-store', [App\Http\Controllers\Dosen\Penilaian\PenilaianSidangController::class, 'penilaian_sidang_store'])->name('dosen.penilaian.sidang-mahasiswa.detail-sidang.penilaian-sidang.store');
                    });
                });
            });

            //Route Pembimbing Mahasiswa
            Route::prefix('pembimbing')->group(function () {
                Route::prefix('bimbingan-akademik')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik'])->name('dosen.pembimbing.bimbingan-akademik');
                    Route::get('/detail/{riwayat}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik_detail'])->name('dosen.pembimbing.bimbingan-akademik.detail');
                    Route::post('/approve-all/{riwayat}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik_approve_all'])->name('dosen.pembimbing.bimbingan-akademik.approve-all');
                    Route::post('/batal-krs/{riwayat}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik_batal_approve'])->name('dosen.pembimbing.bimbingan-akademik.batal-krs');
                    Route::get('/lihat-khs/{riwayat}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'nilai_perkuliahan'])->name('dosen.pembimbing.bimbingan-akademik.lihat-khs');
                    Route::get('{riwayat}/detail-khs/{semester}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'lihat_khs'])->name('dosen.pembimbing.bimbingan-akademik.detail-khs');

                    Route::prefix('riwayat')->group(function(){
                        Route::get('/', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik_riwayat'])->name('dosen.pembimbing.bimbingan-akademik.riwayat');
                        Route::get('/detail/{riwayat}/{semester}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_akademik_riwayat_detail'])->name('dosen.pembimbing.bimbingan-akademik.riwayat.detail');
                    });
                });

                Route::get('/bimbingan-non-akademik', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_non_akademik'])->name('dosen.pembimbing.bimbingan-non-akademik');

                Route::prefix('bimbingan-tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_tugas_akhir'])->name('dosen.pembimbing.bimbingan-tugas-akhir');
                    Route::post('/approve-pembimbing/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'approve_pembimbing'])->name('dosen.pembimbing.bimbingan-tugas-akhir.approve-pembimbing');
                    Route::post('/decline-pembimbing/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'pembatalan_pembimbing'])->name('dosen.pembimbing.bimbingan-tugas-akhir.decline-pembimbing');

                    Route::prefix('asistensi')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'asistensi'])->name('dosen.pembimbing.bimbingan-tugas-akhir.asistensi');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'asistensi_store'])->name('dosen.pembimbing.bimbingan-tugas-akhir.asistensi.store');
                        Route::post('/approve-asistensi/{asistensi}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'asistensi_approve'])->name('dosen.pembimbing.bimbingan-tugas-akhir.asistensi.approve');
                    });

                    Route::prefix('ajuan-sidang')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'ajuan_sidang'])->name('dosen.pembimbing.bimbingan-tugas-akhir.ajuan-sidang');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'ajuan_sidang_store'])->name('dosen.pembimbing.bimbingan-tugas-akhir.ajuan-sidang.store');
                    });

                    Route::prefix('penilaian-sidang')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_sidang'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-sidang');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_sidang_store'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-sidang.store');
                    });

                    Route::prefix('penilaian-langsung')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-langsung');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_store'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-langsung.store');
                    });

                    Route::prefix('penilaian-langsung-tim')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_tim'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-langsung-tim');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_tim_store'])->name('dosen.pembimbing.bimbingan-tugas-akhir.penilaian-langsung-tim.store');
                    });

                    Route::get('/get-dosen', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'get_dosen'])->name('dosen.pembimbing.bimbingan-tugas-akhir.get-dosen');
                });

                Route::prefix('bimbingan-non-tugas-akhir')->group(function(){
                    Route::get('/', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'bimbingan_aktivitas'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir');
                    Route::post('/approve-pembimbing/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'approve_pembimbing'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir.approve-pembimbing');
                    Route::post('/decline-pembimbing/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'pembatalan_pembimbing'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir.decline-pembimbing');

                    Route::prefix('penilaian-langsung')->group(function(){
                        Route::get('/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_aktivitas'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir.penilaian-langsung');
                        Route::get('/dpna/{aktivitas}', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_dpna'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir.penilaian-langsung.dpna');
                        Route::post('/{aktivitas}/store', [App\Http\Controllers\Dosen\Pembimbing\PembimbingMahasiswaController::class, 'penilaian_langsung_store'])->name('dosen.pembimbing.bimbingan-non-tugas-akhir.penilaian-langsung.store');
                    });
                });

            });

            //Route Bantuan
            Route::prefix('bantuan')->group(function () {
                Route::get('/ganti-password', [App\Http\Controllers\Dosen\Bantuan\GantiPasswordController::class, 'ganti_password'])->name('dosen.bantuan.ganti-password');
                Route::post('/proses-ganti-password', [App\Http\Controllers\Dosen\Bantuan\GantiPasswordController::class, 'proses_ganti_password'])->name('dosen.bantuan.proses-ganti-password');
            });

            //Route Kehadiran
            Route::prefix('kehadiran')->group(function () {
                Route::get('/detail-kehadiran-dosen', [App\Http\Controllers\Dosen\Perkuliahan\KehadiranElearningController::class, 'detail_kehadiran_dosen'])->name('dosen.kehadiran.kehadiran-elearning.kehadiran-elearning');
                Route::get('/kehadiran-elearning/detail/{session_id}', [App\Http\Controllers\Dosen\Perkuliahan\KehadiranElearningController::class, 'detail_mahasiswa'])->name('dosen.kehadiran.kehadiran-elearning.detail');
                Route::get('kehadiran-dosen/ajax', [App\Http\Controllers\Dosen\Perkuliahan\KehadiranElearningController::class, 'detail_kehadiran_dosen_Ajax'])->name('dosen.kehadiran.ajax');
                Route::get('/kehadiran-dosen', [App\Http\Controllers\Dosen\Perkuliahan\KehadiranElearningController::class, 'kehadiran_dosen'])->name('dosen.kehadiran.kehadiran-elearning.detail-dosen');
                Route::get('/detail-pertemuan-dosen', [App\Http\Controllers\Dosen\Perkuliahan\KehadiranElearningController::class, 'detail_pertemuan_dosen'])->name('dosen.kehadiran.kehadiran-elearning.detail-pertemuan');
            });
        });
    });
    // ROUTE DOSEN END

    // ROUTE MAHASISWA START
    Route::group(['middleware' => ['role:mahasiswa']], function() {
        Route::prefix('mahasiswa')->group(function () {
            Route::get('/dashboard', [App\Http\Controllers\Mahasiswa\Dashboard\DashboardController::class, 'index'])->name('mahasiswa.dashboard');
            Route::get('/check-sync', [App\Http\Controllers\Mahasiswa\Dashboard\DashboardController::class, 'check_sync'])->name('mahasiswa.check-sync');
            Route::get('/biodata', [App\Http\Controllers\Mahasiswa\Biodata\BiodataController::class, 'index_rev'])->name('mahasiswa.biodata');
            Route::prefix('ukt')->group(function(){
                Route::get('/', [App\Http\Controllers\Mahasiswa\Akademik\BiayaKuliahController::class, 'index'])->name('mahasiswa.biaya-kuliah');
                // Route::post('/store/{kelas}', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'kuisioner_store'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.kuisioner.store');
            });

            Route::get('/krs-magang', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'index'])->name('mahasiswa.krs');
            // Route::get('/krs', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'generateAKM'])->name('mahasiswa.krs');
            Route::prefix('perkuliahan')->group(function () {
                Route::get('/krs', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'view'])->name('mahasiswa.krs.index');
                Route::get('/krs/{id}', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'show'])->name('mahasiswa.krs.show');
                Route::post('/krs/{id}/update', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'updateSksMaksPmm'])->name('mahasiswa.krs.update');


                Route::post('/update-sks-maks-pmm/{id}', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'updateSksMaksPmm'])->name('mahasiswa.krs.sks_maks_pmm.update');

                Route::post('/get-kelas-kuliah', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'get_kelas_kuliah'])->name('mahasiswa.krs.get_kelas_kuliah');
                Route::post('/get-kelas-kuliah-merdeka', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'get_kelas_kuliah_merdeka'])->name('mahasiswa.krs.get_kelas_kuliah_merdeka');
                Route::post('/store-kelas-kuliah', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'ambilKelasKuliah'])->name('mahasiswa.krs.store_kelas_kuliah');
                Route::post('/update-kelas-kuliah', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'update_kelas_kuliah'])->name('mahasiswa.krs.update_kelas_kuliah');
                Route::delete('/{pesertaKelas}/hapus-kelas-kuliah', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'hapus_kelas_kuliah'])->name('mahasiswa.krs.hapus_kelas_kuliah');
                Route::get('/check-kelas-diambil', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'checkKelasDiambil'])->name('mahasiswa.krs.check_kelas_diambil');
                Route::get('/pilih-prodi', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'pilih_prodi'])->name('mahasiswa.krs.pilih_prodi');
                Route::get('/pilih-mk-merdeka', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'pilihMataKuliahMerdeka'])->name('mahasiswa.krs.pilih_mk_merdeka');
                Route::post('/cek-prasyarat', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'cekPrasyarat'])->name('mahasiswa.krs.cek_prasyarat');
                Route::post('/submit-krs', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'submit'])->name('mahasiswa.krs.submit');

                Route::get('/get-aktivitas', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMahasiswaController::class, 'getAktivitas'])->name('mahasiswa.krs.get-aktivitas');
                Route::get('/ambil-aktivitas/{id_matkul}', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMahasiswaController::class, 'ambilAktivitas'])->name('mahasiswa.krs.ambil-aktivitas');
                Route::post('/simpan-aktivitas', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMahasiswaController::class, 'simpanAktivitas'])->name('mahasiswa.krs.simpan-aktivitas');
                Route::get('/get-nama-dosen', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMahasiswaController::class, 'get_dosen'])->name('mahasiswa.krs.dosen-pembimbing.get-dosen');
                Route::delete('/hapus-aktivitas/{id}', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMahasiswaController::class, 'hapusAktivitas'])->name('mahasiswa.krs.hapus-aktivitas');

                //Route for Aktivitas Magang
                Route::prefix('mbkm')->group(function () {
                    Route::get('/', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'view'])->name('mahasiswa.perkuliahan.mbkm.view');
                    Route::get('/daftar-mbkm-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'index_pertukaran'])->name('mahasiswa.perkuliahan.mbkm.pertukaran');
                    Route::get('/daftar-mbkm-non-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'index_non_pertukaran'])->name('mahasiswa.perkuliahan.mbkm.non-pertukaran');
                    Route::get('/tambah-mbkm-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'tambah_pertukaran'])->name('mahasiswa.perkuliahan.mbkm.tambah-pertukaran');
                    Route::get('/tambah-mbkm-non-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'tambah'])->name('mahasiswa.perkuliahan.mbkm.tambah-non-pertukaran');
                    Route::post('/store-non-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'store'])->name('mahasiswa.perkuliahan.mbkm.store');
                    Route::post('/store-pertukaran', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'store_pertukaran'])->name('mahasiswa.perkuliahan.mbkm.store-pertukaran');
                    Route::get('/get-nama-dosen', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'get_dosen'])->name('mahasiswa.perkuliahan.mbkm.get-dosen');
                    Route::delete('/hapus-aktivitas/{id}', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'hapusAktivitas'])->name('mahasiswa.perkuliahan.mbkm.hapus-aktivitas');
                    Route::delete('/hapus-aktivitas-pertukaran/{id}', [App\Http\Controllers\Mahasiswa\Akademik\AktivitasMBKMController::class, 'hapusAktivitas_pertukaran'])->name('mahasiswa.perkuliahan.mbkm.hapus-aktivitas-pertukaran');
                });

                Route::prefix('print')->group(function () {
                    Route::get('/{id_semester}', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'krs_print'])->name('mahasiswa.krs.print');
                    Route::get('/checkDosenPA/{id_semester}', [App\Http\Controllers\Mahasiswa\Akademik\KrsController::class, 'checkDosenPA'])->name('mahasiswa.krs.print.checkDosenPA');
                });
            });

            Route::post('/krs/rps/{id_matkul}', [App\Http\Controllers\Mahasiswa\Akademik\RencanaPembelajaranController::class, 'getRPSData'])->name('mahasiswa.lihat-rps');

            //Route for perkuliahan mahasiswa
            Route::prefix('perkuliahan')->group(function () {
                Route::prefix('nilai-perkuliahan')->group(function(){
                    Route::get('/', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'index'])->name('mahasiswa.perkuliahan.nilai-perkuliahan');
                    // Route::get('/', [App\Http\Controllers\Mahasiswa\Akademik\NilaiUseptController::class, 'devop'])->name('mahasiswa.perkuliahan.nilai-perkuliahan');
                    Route::prefix('kuisioner')->group(function(){
                        Route::get('/{kelas}', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'kuisioner'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.kuisioner');
                        Route::post('/store/{kelas}', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'kuisioner_store'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.kuisioner.store');
                    });
                    Route::get('/{id_semester}/lihat-khs', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'lihat_khs'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.lihat-khs');
                    // Route::get('/{id_semester}/lihat-khs', [App\Http\Controllers\Mahasiswa\Akademik\NilaiUseptController::class, 'devop'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.lihat-khs');
                    
                    Route::get('/{id_matkul}/histori-nilai', [App\Http\Controllers\Mahasiswa\Akademik\NilaiController::class, 'histori_nilai'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.histori-nilai');
                    // Route::get('/{id_matkul}/histori-nilai', [App\Http\Controllers\Mahasiswa\Akademik\NilaiUseptController::class, 'devop'])->name('mahasiswa.perkuliahan.nilai-perkuliahan.histori-nilai');
                });

                Route::get('/nilai-usept', [App\Http\Controllers\Mahasiswa\Akademik\NilaiUseptController::class, 'index'])->name('mahasiswa.perkuliahan.nilai-usept');
                Route::get('/under_devop', [App\Http\Controllers\Mahasiswa\Akademik\NilaiUseptController::class, 'devop'])->name('mahasiswa.perkuliahan.devop');
            });

            //Route for prestasi mahasiswa
            Route::prefix('prestasi')->group(function () {
                Route::get('/prestasi', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'prestasi_mahasiswa'])->name('mahasiswa.prestasi.index');
                Route::get('/prestasi/tambah', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'tambah_prestasi_mahasiswa'])->name('mahasiswa.prestasi.tambah');
                Route::post('/prestasi/store', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'store_prestasi_mahasiswa'])->name('mahasiswa.prestasi.store');
                Route::post('/prestasi/upload/{id}', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'upload_file'])->name('mahasiswa.prestasi.upload');
                Route::get('/prestasi/{id}/edit', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'edit'])->name('mahasiswa.prestasi.edit');
                Route::put('/prestasi/{id}', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'update'])->name('mahasiswa.prestasi.update');
                Route::delete('/{id}', [App\Http\Controllers\Mahasiswa\Prestasi\PrestasiMahasiswaController::class, 'delete_prestasi_mahasiswa'])->name('mahasiswa.prestasi.hapus');
            });

            // Route for Prestasi SKPI Mahasiswa
            Route::prefix('prestasi-skpi')->group(function () {
                Route::get('/', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'prestasi_mahasiswa'])->name('mahasiswa.prestasi-skpi.index');
                Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'tambah_prestasi_mahasiswa'])->name('mahasiswa.prestasi-skpi.tambah');
                Route::post('/store', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'store_prestasi_mahasiswa'])->name('mahasiswa.prestasi-skpi.store');
                Route::get('/{id}/edit', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'edit'])->name('mahasiswa.prestasi-skpi.edit');
                Route::put('/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'update'])->name('mahasiswa.prestasi-skpi.update');
                Route::post('/upload/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'upload_file'])->name('mahasiswa.prestasi-skpi.upload');
                Route::delete('/{id}/delete', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'delete_prestasi_mahasiswa'])->name('mahasiswa.prestasi-skpi.delete');
                Route::get('/get-dosen', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'get_dosen'])->name('mahasiswa.prestasi-skpi.get-dosen');
                Route::get('/get-mahasiswa', [App\Http\Controllers\Mahasiswa\Pelaporan\PrestasiMahasiswaController::class, 'get_mahasiswa'])->name('mahasiswa.prestasi-skpi.get-mahasiswa');
            });

            Route::prefix('organisasi')->group(function () {
                Route::get('/', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'index'])->name('mahasiswa.organisasi.index');
                Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'tambah'])->name('mahasiswa.organisasi.tambah');
                Route::post('/store', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'store'])->name('mahasiswa.organisasi.store');
                Route::get('/edit/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'edit'])->name('mahasiswa.organisasi.edit');
                Route::put('/update/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'update'])->name('mahasiswa.organisasi.update');
                Route::delete('/hapus/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'destroy'])->name('mahasiswa.organisasi.destroy');
                Route::post('/sync-pdunsri/{id}', [App\Http\Controllers\Mahasiswa\Pelaporan\OrganisasiMahasiswaController::class, 'syncPdUnsri'])->name('mahasiswa.organisasi.sync-pdunsri');
            });

            Route::prefix('bimbingan-tugas-akhir')->group(function(){
                Route::get('/', [App\Http\Controllers\Mahasiswa\Bimbingan\BimbinganController::class, 'bimbingan_tugas_akhir'])->name('mahasiswa.bimbingan.bimbingan-tugas-akhir');

                Route::prefix('asistensi')->group(function(){
                    Route::get('/{aktivitas}', [App\Http\Controllers\Mahasiswa\Bimbingan\BimbinganController::class, 'asistensi'])->name('mahasiswa.bimbingan.bimbingan-tugas-akhir.asistensi');
                    Route::post('/{aktivitas}/store', [App\Http\Controllers\Mahasiswa\Bimbingan\BimbinganController::class, 'asistensi_store'])->name('mahasiswa.bimbingan.bimbingan-tugas-akhir.asistensi.store');
                    Route::delete('/{aktivitas}', [App\Http\Controllers\Mahasiswa\Bimbingan\BimbinganController::class, 'asistensi_destroy'])->name('mahasiswa.bimbingan.bimbingan-tugas-akhir.destroy');
                });
            });

            //Route for pengajuan cuti
            Route::prefix('pengajuan-cuti')->group(function () {
                Route::get('/', [App\Http\Controllers\Mahasiswa\Pengajuan\CutiController::class, 'index'])->name('mahasiswa.pengajuan-cuti.index');
                Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Pengajuan\CutiController::class, 'tambah'])->name('mahasiswa.pengajuan-cuti.tambah');
                Route::post('/store', [App\Http\Controllers\Mahasiswa\Pengajuan\CutiController::class, 'store'])->name('mahasiswa.pengajuan-cuti.store');
                Route::delete('/hapus-cuti/{id_cuti}', [App\Http\Controllers\Mahasiswa\Pengajuan\CutiController::class, 'delete'])->name('mahasiswa.pengajuan-cuti.delete');
            });
            //Route for penundaan bayar
            Route::prefix('penundaan-bayar')->group(function () {
                Route::get('/', [App\Http\Controllers\Mahasiswa\Pengajuan\PenundaanBayarController::class, 'index'])->name('mahasiswa.penundaan-bayar.index');
                Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Pengajuan\PenundaanBayarController::class, 'tambah'])->name('mahasiswa.penundaan-bayar.tambah');
                Route::post('/store', [App\Http\Controllers\Mahasiswa\Pengajuan\PenundaanBayarController::class, 'store'])->name('mahasiswa.penundaan-bayar.store');
                Route::delete('/hapus/{id}', [App\Http\Controllers\Mahasiswa\Pengajuan\PenundaanBayarController::class, 'delete'])->name('mahasiswa.penundaan-bayar.delete');
            });


            Route::prefix('kelulusan')->group(function () {
                Route::prefix('eligible')->group(function () {
                    Route::get('/', [App\Http\Controllers\Mahasiswa\Kelulusan\EligibleController::class, 'index'])->name('mahasiswa.kelulusan.eligible.index');
                    // Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'tambah'])->name('mahasiswa.kelulusan.wisuda.tambah');
                    // Route::get('/data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_induk'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-induk');
                    // Route::get('/data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_akademik'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-akademik');
                    // Route::get('/data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_tugas_akhir'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-tugas-akhir');
                    // Route::get('/data-wisuda', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_wisuda'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-wisuda');
                    // Route::get('/data-skpi', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_skpi'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-skpi');
                    // Route::post('/store', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'store'])->name('mahasiswa.kelulusan.wisuda.store');
                    // Route::post('/store-data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_induk_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-induk-store');
                    // Route::post('/store-data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_akademik_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-akademik-store');
                    // Route::post('/store-data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_tugas_akhir_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-tugas-akhir-store');
                    // Route::post('/store-data-wisuda', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_wisuda_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-wisuda-store');

                    // Route::post('/store-data-skpi', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'skpi_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-skpi-store');
                    // Route::post('/data-skpi/store', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_skpi_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-skpi.store');
                    // Route::put('/data-skpi/update/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_skpi_update'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-skpi.update');
                    // Route::delete('/data-skpi/delete/{id}',[App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_skpi_delete'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-skpi-delete');

                    // Route::get('/resume-yudisium', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'resume_yudisium'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.resume.index');
                    // Route::post('/resume-yudisium/store', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'finalisasi_data'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.finalisasi');
                    
                    // Route::get('/transkrip', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'transkrip_mahasiswa'])->name('mahasiswa.kelulusan.wisuda.transkrip');
                    // Route::get('/formulir/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'peserta_formulir'])->name('mahasiswa.kelulusan.wisuda.formulir');
                    // Route::delete('/hapus/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'delete'])->name('mahasiswa.kelulusan.wisuda.delete');
                    // Route::get('/get-wilayah', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'get_wilayah'])->name('mahasiswa.kelulusan.wisuda.get-wilayah');
                    // Route::get('/get-kecamatan', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'get_kecamatan'])->name('mahasiswa.kelulusan.wisuda.get-kecamatan');
                });

                Route::prefix('pendaftaran-yudisium')->group(function () {
                    Route::get('/', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'index'])->name('mahasiswa.kelulusan.yudisium.index');
                    Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'tambah'])->name('mahasiswa.kelulusan.yudisium.tambah');
                    Route::get('/data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_induk'])->name('mahasiswa.kelulusan.yudisium.data-induk');
                    Route::get('/data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_akademik'])->name('mahasiswa.kelulusan.yudisium.data-akademik');
                    Route::get('/data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_tugas_akhir'])->name('mahasiswa.kelulusan.yudisium.data-tugas-akhir');
                    Route::post('/store', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'store'])->name('mahasiswa.kelulusan.yudisium.store');
                    Route::post('/store-data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_induk_store'])->name('mahasiswa.kelulusan.yudisium.data-induk-store');
                    Route::post('/store-data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_akademik_store'])->name('mahasiswa.kelulusan.yudisium.data-akademik-store');
                    Route::post('/store-data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'data_tugas_akhir_store'])->name('mahasiswa.kelulusan.yudisium.data-tugas-akhir-store');

                    Route::get('/resume-yudisium', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'resume_yudisium'])->name('mahasiswa.kelulusan.yudisium.resume.index');
                    Route::post('/resume-yudisium/save', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'simpan_data'])->name('mahasiswa.kelulusan.yudisium.simpan');
                    Route::post('/resume-yudisium/store', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'finalisasi_data'])->name('mahasiswa.kelulusan.yudisium.finalisasi');

                    
                    Route::get('/transkrip', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'transkrip_mahasiswa'])->name('mahasiswa.kelulusan.yudisium.transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'peserta_formulir'])->name('mahasiswa.kelulusan.yudisium.formulir');
                    Route::delete('/hapus/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'delete'])->name('mahasiswa.kelulusan.yudisium.delete');
                    Route::get('/get-wilayah', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'get_wilayah'])->name('mahasiswa.kelulusan.yudisium.get-wilayah');
                    Route::get('/get-kecamatan', [App\Http\Controllers\Mahasiswa\Kelulusan\YudisiumController::class, 'get_kecamatan'])->name('mahasiswa.kelulusan.yudisium.get-kecamatan');
                });

                Route::prefix('wisuda')->group(function () {
                    Route::get('/', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'index'])->name('mahasiswa.kelulusan.wisuda.index');
                    Route::get('/tambah', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'tambah'])->name('mahasiswa.kelulusan.wisuda.tambah');
                    // Route::get('/data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_induk'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-induk');
                    // Route::get('/data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_akademik'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-akademik');
                    // Route::get('/data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_tugas_akhir'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-tugas-akhir');
                    Route::get('/data-wisuda', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_wisuda'])->name('mahasiswa.kelulusan.wisuda.data-wisuda');
                    Route::get('/data-skpi', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_skpi'])->name('mahasiswa.kelulusan.wisuda.data-skpi');
                    // Route::post('/store', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'store'])->name('mahasiswa.kelulusan.wisuda.store');
                    // Route::post('/store-data-induk', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_induk_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-induk-store');
                    // Route::post('/store-data-akademik', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_akademik_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-akademik-store');
                    // Route::post('/store-data-tugas-akhir', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_tugas_akhir_store'])->name('mahasiswa.kelulusan.wisuda.pendaftaran.data-tugas-akhir-store');
                    Route::post('/store-data-wisuda', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_wisuda_store'])->name('mahasiswa.kelulusan.wisuda.data-wisuda-store');

                    Route::post('/store-data-skpi', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'skpi_store'])->name('mahasiswa.kelulusan.wisuda.data-skpi-store');
                    Route::post('/data-skpi/store', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_skpi_store'])->name('mahasiswa.kelulusan.wisuda.data-skpi.store');
                    Route::put('/data-skpi/update/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_skpi_update'])->name('mahasiswa.kelulusan.wisuda.data-skpi.update');
                    Route::delete('/data-skpi/delete/{id}',[App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'data_skpi_delete'])->name('mahasiswa.kelulusan.wisuda.data-skpi-delete');

                    Route::get('/resume-yudisium', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'resume_yudisium'])->name('mahasiswa.kelulusan.wisuda.resume.index');
                    Route::post('/resume-yudisium/store', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'finalisasi_data'])->name('mahasiswa.kelulusan.wisuda.finalisasi');
                    
                    // Route::get('/transkrip', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'transkrip_mahasiswa'])->name('mahasiswa.kelulusan.wisuda.transkrip');
                    Route::get('/formulir/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'peserta_formulir'])->name('mahasiswa.kelulusan.wisuda.formulir');
                    // Route::delete('/hapus/{id}', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'delete'])->name('mahasiswa.kelulusan.wisuda.delete');
                    // Route::get('/get-wilayah', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'get_wilayah'])->name('mahasiswa.kelulusan.wisuda.get-wilayah');
                    // Route::get('/get-kecamatan', [App\Http\Controllers\Mahasiswa\Kelulusan\WisudaController::class, 'get_kecamatan'])->name('mahasiswa.kelulusan.wisuda.get-kecamatan');
                });
            });
            

            // Route::get('/nilai-suliet', [App\Http\Controllers\Mahasiswa\SKPIController::class, 'index'])->name('mahasiswa.nilai-suliet');
            Route::get('/kegiatan-akademik', [App\Http\Controllers\Mahasiswa\KegiatanController::class, 'akademik'])->name('mahasiswa.akademik');
            Route::get('/kegiatan-seminar', [App\Http\Controllers\Mahasiswa\KegiatanController::class, 'seminar'])->name('mahasiswa.seminar');
            // Route::get('/pengajuan-cuti', [App\Http\Controllers\Mahasiswa\CutiController::class, 'index'])->name('mahasiswa.pengajuan-cuti');

            //Route Lain-lain
            // Route Pemilihan Presma
            // Route::get('/pemilihan-presma', [App\Http\Controllers\Mahasiswa\LainLainController::class, 'pemilihanPresma'])->name('mahasiswa.lain-lain.pemilihan-presma.index');
            // Route::post('/pemilihan-presma/vote', [App\Http\Controllers\Mahasiswa\LainLainController::class, 'submitVote'])->name('mahasiswa.lain-lain.pemilihan-presma.vote');
            Route::prefix('/lain-lain')->group(function () {
                Route::prefix('/pemilihan-presma')->group(function () {
                    Route::get('/', [App\Http\Controllers\Mahasiswa\LainLainController::class, 'index'])->name('mahasiswa.lain-lain.presiden-mahasiswa.index');
                    Route::get('/tata-tertib', [App\Http\Controllers\Mahasiswa\LainLainController::class, 'tataTertib'])->name('mahasiswa.lain-lain.presiden-mahasiswa.tata-tertib');
                    Route::post('/vote', [App\Http\Controllers\Mahasiswa\LainLainController::class, 'vote'])->name('mahasiswa.lain-lain.presiden-mahasiswa.vote');
                });
            });

            //Route Bantuan
            Route::prefix('bantuan')->group(function () {
                Route::get('/ganti-password', [App\Http\Controllers\Mahasiswa\Bantuan\GantiPasswordController::class, 'ganti_password'])->name('mahasiswa.bantuan.ganti-password');
                Route::post('/proses-ganti-password', [App\Http\Controllers\Mahasiswa\Bantuan\GantiPasswordController::class, 'proses_ganti_password'])->name('mahasiswa.bantuan.proses-ganti-password');
            });
        });
    });
    // ROUTE MAHASISWA END
    

});
;
