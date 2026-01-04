<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Import DB Facade

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        // Data array untuk dimasukkan ke database
        $obats = [
            ['nama' => 'Paracetamol 500mg', 'kategori' => 'Analgesik', 'stok' => 50],
            ['nama' => 'Amoxicillin 250mg', 'kategori' => 'Antibiotik', 'stok' => 15],
            ['nama' => 'Antasida Doen', 'kategori' => 'Obat Lambung', 'stok' => 40],
            ['nama' => 'Ceterizine', 'kategori' => 'Antihistamin', 'stok' => 25],
            ['nama' => 'Vitamin B Complex', 'kategori' => 'Suplemen', 'stok' => 100],
            ['nama' => 'Betadine 30ml', 'kategori' => 'Antiseptik', 'stok' => 10],
            ['nama' => 'Dexamethasone', 'kategori' => 'Kortikosteroid', 'stok' => 35],
        ];

        // Memasukkan data ke tabel 'obats'
        DB::table('obats')->insert($obats);
    }
}