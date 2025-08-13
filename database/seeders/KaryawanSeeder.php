<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data untuk diinsert
        $data = [
            [
                'Nama_Karyawan' => 'Budi Santoso',
                'Email_Karyawan' => 'budi@gmail.com',
                'Password' => bcrypt('password123'),
                'Company' => 'PT Pinang Coal Indonesia',
                'Alamat' => 'Jl. Merdeka No. 1, Jakarta',
                'No_Telepon' => '081234567890',
                'Tanggal_Lahir' => '1990-01-15',
                'Jenis_Kelamin' => 'Laki-laki',
                'Departement' => 'IT',
                'Jabatan' => 'Manager',
                'Tanggal_Masuk' => '2020-05-10',
                'Status_Karyawan' => 'Aktif',
                'Role' => 'Manager',
            ],
            [
                'Nama_Karyawan' => 'Siti Aminah',
                'Email_Karyawan' => 'siti@gmail.com',
                'Password' => bcrypt('password123'),
                'Company' => 'PT Pinang Coal Indonesia',
                'Alamat' => 'Jl. Sejahtera No. 20, Bandung',
                'No_Telepon' => '082345678901',
                'Tanggal_Lahir' => '1995-03-20',
                'Jenis_Kelamin' => 'Perempuan',
                'Departement' => 'Finance',
                'Jabatan' => 'Staff',
                'Tanggal_Masuk' => '2021-06-15',
                'Status_Karyawan' => 'Aktif',
                'Role' => 'Employee',
            ],
            [
                'Nama_Karyawan' => 'Ahmad Fadli',
                'Email_Karyawan' => 'ahmad@gmail.com',
                'Password' => bcrypt('password123'),
                'Company' => 'PT Pinang Coal Indonesia',
                'Alamat' => 'Jl. Mawar No. 5, Surabaya',
                'No_Telepon' => '083456789012',
                'Tanggal_Lahir' => '1988-11-10',
                'Jenis_Kelamin' => 'Laki-laki',
                'Departement' => 'Procurement',
                'Jabatan' => 'Supervisor',
                'Tanggal_Masuk' => '2019-02-01',
                'Status_Karyawan' => 'Aktif',
                'Role' => 'Admin',
            ],
            [
                'Nama_Karyawan' => 'Rina Kartika',
                'Email_Karyawan' => 'rina@gmail.com',
                'Password' => bcrypt('password123'),
                'Company' => 'PT Pinang Coal Indonesia',
                'Alamat' => 'Jl. Anggrek No. 10, Yogyakarta',
                'No_Telepon' => '084567890123',
                'Tanggal_Lahir' => '1993-07-25',
                'Jenis_Kelamin' => 'Perempuan',
                'Departement' => 'Human Resource',
                'Jabatan' => 'Staff',
                'Tanggal_Masuk' => '2022-01-01',
                'Status_Karyawan' => 'Aktif',
                'Role' => 'Employee',
            ],
        ];

        // Masukkan data ke database
        foreach ($data as $item) {
            $kodeKaryawan = User::generateKodeKaryawan(); // Panggil metode generate kode
            $item['Kode_Karyawan'] = $kodeKaryawan; // Tambahkan kode karyawan ke data
            $item['created_at'] = now();
            $item['updated_at'] = now();

            DB::table('datakaryawan')->insert($item);
        }
    }
}

