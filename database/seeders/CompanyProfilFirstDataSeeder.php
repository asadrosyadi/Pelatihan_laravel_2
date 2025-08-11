<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyProfilFirstDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profil')->insert([
            'uuid' => '2644b3a6-5e8b-4b46-8d13-886122b3e154',
            'nama_perusahaan' => 'Widantech',
            'deskripsi' => 'Perusahaan Konsultan IT',
            'about_us' => 'Perusahaan Konsultan IT',
            'kontak_wa' => '012345678',
            'instagram' => 'nusacodes',
            'logo' => '',
        ]);
    }
}
