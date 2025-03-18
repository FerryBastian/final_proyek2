<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $guru = Guru::all();
        $siswa = Siswa::all();

        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('admin123'),
            'roles' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        DB::table('users')->insert([
            'name' => 'Hendra Gunawan Parulian, S.Pd., M.Pd',
            'email' => 'hendra@mail.com',
            'password' => Hash::make('hendra123'),
            'roles' => 'guru',
            'nip' => '198206212006041007',
        ]);

        DB::table('users')->insert([
            'name' => 'Maria Goretti S. Pd',
            'email' => 'maria@mail.com',
            'password' => Hash::make('maria123'),
            'roles' => 'guru',
            'nip' => '196502061989032003',
        ]);
        DB::table('users')->insert([
            'name' => 'Norma Siagian, S.Pd',
            'email' => 'norma@mail.com',
            'password' => Hash::make('norma123'),
            'roles' => 'guru',
            'nip' => '196607121990032001',
        ]);
        DB::table('users')->insert([
            'name' => 'Saut T.T. Sigalingging, S.Pd',
            'email' => 'saut@mail.com',
            'password' => Hash::make('saut123'),
            'roles' => 'guru',
            'nip' => '196404181990031006',
        ]);
        DB::table('users')->insert([
            'name' => 'Fince Panjaitan, S.Pd., M.Si',
            'email' => 'fince@mail.com',
            'password' => Hash::make('fince123'),
            'roles' => 'guru',
            'nip' => '196608071991032004',
        ]);
        DB::table('users')->insert([
            'name' => 'Derimse Tumanggor, S.Pd',
            'email' => 'derimse@mail.com',
            'password' => Hash::make('123'),
            'roles' => 'guru',
            'nip' => '196704151992032010',
        ]);
        

       
        DB::table('users')->insert([
            'name' => 'Kevin Hartanto',
            'email' => 'siswa1@mail.com',
            'password' => Hash::make('siswa123'),
            'roles' => 'siswa',
            'nis' => '123454321',
        ]);

        DB::table('users')->insert([
            'name' => 'Siska Saraswati',
            'email' => 'siswa2@mail.com',
            'password' => Hash::make('siswa123'),
            'roles' => 'siswa',
            'nis' => '543212345',
        ]);

        // update user_id to guru table as user id
        foreach ($guru as $g) {
            DB::table('gurus')->where('nip', $g->nip)->update([
                'user_id' => DB::table('users')->where('nip', $g->nip)->first()->id
            ]);
        }

        // update user_id to siswa table as user id
        foreach ($siswa as $s) {
            DB::table('siswas')->where('nis', $s->nis)->update([
                'user_id' => DB::table('users')->where('nis', $s->nis)->first()->id
            ]);
        }
    }
}
