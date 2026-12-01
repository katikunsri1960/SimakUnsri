<?php

namespace App\Models\Connection;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Registrasi extends Model
{
    use HasFactory;

    protected $connection = 'reg_con'; // Koneksi Laman Reg
    protected $table = 'reg_master';

    protected function newBaseQueryBuilder()
    {
        $connection = $this->getConnection();

        return new class($connection, $connection->getQueryGrammar(), $connection->getPostProcessor()) extends QueryBuilder {
            protected function runSelect()
            {
                $cacheKey = 'reg_con_' . md5($this->toSql() . serialize($this->getBindings()));

                if (Cache::has($cacheKey)) {
                    return Cache::get($cacheKey);
                }

                try {
                    $result = parent::runSelect();
                    Cache::put($cacheKey, $result, now()->addMinutes(30));

                    return $result;
                } catch (\Throwable $e) {
                    Log::warning('Koneksi reg_con gagal/penuh (diabaikan): ' . $e->getMessage());

                    // Mengembalikan array kosong agar ->first() / ->pluck()->first() menghasilkan null tanpa crash
                    return [];
                } finally {
                    DB::disconnect('reg_con');
                }
            }
        };
    }
}