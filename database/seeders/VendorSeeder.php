<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            // Menentukan vendor-vendor yang akan dimasukkan
            $vendors = [
                [
                    'Nama_Vendor' => 'Vendor A',
                    'Alamat_Vendor' => 'Alamat Vendor A',
                    'No_Telp_Vendor' => '08123456789',
                    'Email_Vendor' => 'vendorA@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'John Doe',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0001',
                    'NPWP' => '01.234.567.8-901.000', // NPWP untuk Vendor A
                ],
                [
                    'Nama_Vendor' => 'Vendor B',
                    'Alamat_Vendor' => 'Alamat Vendor B',
                    'No_Telp_Vendor' => '08123456780',
                    'Email_Vendor' => 'vendorB@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Jane Doe',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0001',
                    'NPWP' => '02.234.567.8-902.000', // NPWP untuk Vendor B
                ],
                [
                    'Nama_Vendor' => 'Vendor C',
                    'Alamat_Vendor' => 'Alamat Vendor C',
                    'No_Telp_Vendor' => '08123456781',
                    'Email_Vendor' => 'vendorC@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Chris Doe',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0003',
                    'NPWP' => '03.234.567.8-903.000', // NPWP untuk Vendor C
                ],
                [
                    'Nama_Vendor' => 'Vendor D',    
                    'Alamat_Vendor' => 'Alamat Vendor D',
                    'No_Telp_Vendor' => '08123456782',
                    'Email_Vendor' => 'vendorD@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'David Smith',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0003',
                    'NPWP' => '04.234.567.8-904.000', // NPWP untuk Vendor D
                ],
                [
                    'Nama_Vendor' => 'Vendor E',
                    'Alamat_Vendor' => 'Alamat Vendor E',
                    'No_Telp_Vendor' => '08123456783',
                    'Email_Vendor' => 'vendorE@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Eva Green',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0005',
                    'NPWP' => '05.234.567.8-905.000', // NPWP untuk Vendor E
                ],
                [
                    'Nama_Vendor' => 'Vendor F',
                    'Alamat_Vendor' => 'Alamat Vendor F',
                    'No_Telp_Vendor' => '08123456784',
                    'Email_Vendor' => 'vendorF@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Franklin Lee',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0006',
                    'NPWP' => '06.234.567.8-906.000', // NPWP untuk Vendor F
                ],
                [
                    'Nama_Vendor' => 'Vendor G',
                    'Alamat_Vendor' => 'Alamat Vendor G',
                    'No_Telp_Vendor' => '08123456785',
                    'Email_Vendor' => 'vendorG@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Grace Lee',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0007',
                    'NPWP' => '07.234.567.8-907.000', // NPWP untuk Vendor G
                ],
                [
                    'Nama_Vendor' => 'Vendor H',
                    'Alamat_Vendor' => 'Alamat Vendor H',
                    'No_Telp_Vendor' => '08123456786',
                    'Email_Vendor' => 'vendorH@gmail.com',
                    'Password' => bcrypt('password123'),
                    'PIC_Vendor' => 'Henry Ford',
                    'Status_Vendor' => 'Active',
                    'Kode_Kategori' => 'KTG-0008',
                    'NPWP' => '08.234.567.8-908.000', // NPWP untuk Vendor H
                ],
            ];
            
    
            // Menambahkan vendor ke dalam tabel vendor
            foreach ($vendors as $vendor) {
                Vendor::create([
                    'Kode_Vendor' => Vendor::generateKodeVendor(),
                    'NPWP' => $vendor['NPWP'],
                    'Nama_Vendor' => $vendor['Nama_Vendor'],
                    'Alamat_Vendor' => $vendor['Alamat_Vendor'],
                    'No_Telp_Vendor' => $vendor['No_Telp_Vendor'],
                    'Email_Vendor' => $vendor['Email_Vendor'],
                    'Password' => $vendor['Password'],
                    'PIC_Vendor' => $vendor['PIC_Vendor'],
                    'Status_Vendor' => $vendor['Status_Vendor'],
                    'Kode_Kategori' => $vendor['Kode_Kategori'], // Relasi dengan kategori
                ]);
            }
        }
    }
