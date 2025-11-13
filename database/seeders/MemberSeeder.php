<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('members')->insert([
            'nama'=>'no_name',
            'no_tlp'=>null,
            'tgl_daftar'=> null,
            'status'=>'tidak',
            'member'=>'no'
        ]);
    }
}
