<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class seeder_dummy extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    DB::table('tabel_testimoni')->insert([
            [
                'nama_pemberi_testimoni' => "As'ad Rosyadi",
                'isi_testimoni' => 'Pelayanan sangat memuaskan dan profesional.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pemberi_testimoni' => 'Siamang',
                'isi_testimoni' => 'Saya sangat merekomendasikan layanan ini!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
