<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('berandas')->insert([
            'judul' => 'Keindahan Bunga Hiasi Musim Mekar di Berbagai Daerah',
            'image' => 'bunga.png',
            'deskripsi' => 'Musim mekar bunga kembali menghadirkan pemandangan indah di berbagai wilayah.
            Beragam jenis bunga bermekaran dan menghiasi taman, pekarangan rumah, hingga kawasan wisata alam.
            Fenomena ini tidak hanya mempercantik lingkungan, tetapi juga menarik perhatian masyarakat dan wisatawan🌸🌼'
        ]);

        DB::table('categories')->insert([
            'name' => 'Teknologi',
        ]);
    }
}
