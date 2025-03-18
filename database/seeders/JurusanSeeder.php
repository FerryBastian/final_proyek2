<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('jurusans')->insert([
            'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga (AKL)',
        ]);

        DB::table('jurusans')->insert([
            'nama_jurusan' => 'Otomatisasi Tata Kelola Perkantoran (OTKP)',
        ]);
        DB::table('jurusans')->insert([
            'nama_jurusan' => 'Bisnis Daring dan Pemasaran (BDP)',
        ]);
        DB::table('jurusans')->insert([
            'nama_jurusan' => 'Usaha Perjalanan Wisata (UPW)',
        ]);
        DB::table('jurusans')->insert([
            'nama_jurusan' => 'Seluruh Jurusan',
        ]);
    }
}
