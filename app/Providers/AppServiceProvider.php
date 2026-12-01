<?php

namespace App\Providers;

use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\Looping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $disconnectReg = function () {
            try {
                DB::disconnect('reg_con');
            } catch (\Throwable $e) {
                // Abaikan jika koneksi sudah terputus sebelumnya
            }
        };

        // Putus koneksi reg_con setiap kali 1 job selesai diproses
        Queue::after(function (JobProcessed $event) use ($disconnectReg) {
            $disconnectReg();
        });

        // Putus koneksi reg_con jika job mengalami error / gagal
        Queue::failing(function (JobFailed $event) use ($disconnectReg) {
            $disconnectReg();
        });

        // Pastikan tidak ada koneksi sisa sebelum worker mengambil job berikutnya
        Queue::looping(function (Looping $event) use ($disconnectReg) {
            $disconnectReg();
        });
    }
}