<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'name' => 'Peralatan Laboratorium',
                'description' => 'Peralatan untuk keperluan laboratorium penelitian',
            ],
            [
                'name' => 'Peralatan Komputer',
                'description' => 'Peralatan teknologi dan komputer',
            ],
            [
                'name' => 'Peralatan Presentasi',
                'description' => 'Peralatan untuk kegiatan presentasi dan rapat',
            ],
            [
                'name' => 'Peralatan Praktikum',
                'description' => 'Peralatan untuk praktikum dan percobaan',
            ],
        ];

        DB::table('kategoris')->insert($kategoris);
    }
}
