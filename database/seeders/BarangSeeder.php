<?php

namespace Database\Seeders;

use App\Models\MasterBarang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
       // Barang untuk Vendor A
MasterBarang::create([
    'Kode_Barang' => 'BRG-0001',
    'Kode_Kategori' => 'KTG-0001', // Kategori Peralatan Kantor
    'Nama_Barang' => 'Meja Kantor',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0001',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0002',
    'Kode_Kategori' => 'KTG-0001', // Kategori Peralatan Kantor
    'Nama_Barang' => 'Kursi Kantor',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0001',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0003',
    'Kode_Kategori' => 'KTG-0001', // Kategori Peralatan Kantor
    'Nama_Barang' => 'Lemari Arsip',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0001',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor B
MasterBarang::create([
    'Kode_Barang' => 'BRG-0004',
    'Kode_Kategori' => 'KTG-0002', // Kategori Alat Tulis Kantor (ATK)
    'Nama_Barang' => 'Pulpen',
    'Satuan' => 'Box',
    'Kode_Vendor' => 'Vendor0002',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0005',
    'Kode_Kategori' => 'KTG-0002', // Kategori Alat Tulis Kantor (ATK)
    'Nama_Barang' => 'Pensil',
    'Satuan' => 'Box',
    'Kode_Vendor' => 'Vendor0002',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0006',
    'Kode_Kategori' => 'KTG-0002', // Kategori Alat Tulis Kantor (ATK)
    'Nama_Barang' => 'Kertas A4',
    'Satuan' => 'Ream',
    'Kode_Vendor' => 'Vendor0002',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor C
MasterBarang::create([
    'Kode_Barang' => 'BRG-0007',
    'Kode_Kategori' => 'KTG-0003', // Kategori Perangkat IT dan Elektronik
    'Nama_Barang' => 'Laptop',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0003',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0008',
    'Kode_Kategori' => 'KTG-0003', // Kategori Perangkat IT dan Elektronik
    'Nama_Barang' => 'Mouse Wireless',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0003',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0009',
    'Kode_Kategori' => 'KTG-0003', // Kategori Perangkat IT dan Elektronik
    'Nama_Barang' => 'Keyboard Mechanical',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0003',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor D
MasterBarang::create([
    'Kode_Barang' => 'BRG-0010',
    'Kode_Kategori' => 'KTG-0004', // Kategori Peralatan Kebersihan
    'Nama_Barang' => 'Sapu',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0004',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0011',
    'Kode_Kategori' => 'KTG-0004', // Kategori Peralatan Kebersihan
    'Nama_Barang' => 'Kain Lap',
    'Satuan' => 'Box',
    'Kode_Vendor' => 'Vendor0004',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0012',
    'Kode_Kategori' => 'KTG-0004', // Kategori Peralatan Kebersihan
    'Nama_Barang' => 'Tempat Sampah',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0004',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor E
MasterBarang::create([
    'Kode_Barang' => 'BRG-0013',
    'Kode_Kategori' => 'KTG-0005', // Kategori Perlengkapan Meeting dan Presentasi
    'Nama_Barang' => 'Proyektor',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0005',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0014',
    'Kode_Kategori' => 'KTG-0005', // Kategori Perlengkapan Meeting dan Presentasi
    'Nama_Barang' => 'Papan Tulis',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0005',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0015',
    'Kode_Kategori' => 'KTG-0005', // Kategori Perlengkapan Meeting dan Presentasi
    'Nama_Barang' => 'Whiteboard Marker',
    'Satuan' => 'Box',
    'Kode_Vendor' => 'Vendor0005',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor F
MasterBarang::create([
    'Kode_Barang' => 'BRG-0016',
    'Kode_Kategori' => 'KTG-0006', // Kategori Alat dan Bahan Pantry
    'Nama_Barang' => 'Kettle',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0006',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0017',
    'Kode_Kategori' => 'KTG-0006', // Kategori Alat dan Bahan Pantry
    'Nama_Barang' => 'Kompor Listrik',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0006',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0018',
    'Kode_Kategori' => 'KTG-0006', // Kategori Alat dan Bahan Pantry
    'Nama_Barang' => 'Panci',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0006',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

// Barang untuk Vendor G
MasterBarang::create([
    'Kode_Barang' => 'BRG-0019',
    'Kode_Kategori' => 'KTG-0007', // Kategori Perlengkapan Kesehatan dan P3K
    'Nama_Barang' => 'Kotak P3K',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0007',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0020',
    'Kode_Kategori' => 'KTG-0007', // Kategori Perlengkapan Kesehatan dan P3K
    'Nama_Barang' => 'Masker',
    'Satuan' => 'Box',
    'Kode_Vendor' => 'Vendor0007',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

MasterBarang::create([
    'Kode_Barang' => 'BRG-0021',
    'Kode_Kategori' => 'KTG-0007', // Kategori Perlengkapan Kesehatan dan P3K
    'Nama_Barang' => 'Thermometer',
    'Satuan' => 'Unit',
    'Kode_Vendor' => 'Vendor0007',
    'Jumlah_Stok_Barang' => 0,
    'Jumlah_Barang_Masuk' => 0,
    'Jumlah_Barang_Keluar' => 0,
    'Jumlah_Barang_Akhir' => 0,
]);

    }
}
