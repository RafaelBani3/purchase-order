<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Menentukan kategori-kategori yang akan dimasukkan
       $categories = [
        ['Nama_Kategori' => 'Peralatan Kantor'],
        ['Nama_Kategori' => 'Alat Tulis Kantor (ATK)'],
        ['Nama_Kategori' => 'Perangkat IT dan Elektronik'],
        ['Nama_Kategori' => 'Peralatan Kebersihan'],
        ['Nama_Kategori' => 'Perlengkapan Meeting dan Presentasi'],
        ['Nama_Kategori' => 'Alat dan Bahan Pantry'],
        ['Nama_Kategori' => 'Perlengkapan Kesehatan dan P3K'],
        ['Nama_Kategori' => 'Bahan dan Alat Listrik'],
    ];

    // Menambahkan kategori ke dalam tabel kategori
    foreach ($categories as $category) {
        Kategori::create([
            'Kode_Kategori' => Kategori::generateKodeKategori(),
            'Nama_Kategori' => $category['Nama_Kategori'],
        ]);
    }
}
}
