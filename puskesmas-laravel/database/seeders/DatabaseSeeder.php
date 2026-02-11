<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator Puskesmas',
            'email' => 'admin@puskesmas.com',
            'role' => 'admin',
        ]);

        // Create Dokter 1
        $userDokter1 = User::create([
            'username' => 'dokter1',
            'password' => Hash::make('dokter123'),
            'nama_lengkap' => 'Dr. Ahmad Yani',
            'email' => 'ahmad@puskesmas.com',
            'role' => 'dokter',
        ]);

        Dokter::create([
            'user_id' => $userDokter1->id,
            'spesialisasi' => 'Umum',
            'no_telepon' => '081234567890',
            'jadwal_praktik' => 'Senin-Jumat: 08:00-14:00',
            'status' => 'aktif',
        ]);

        // Create Dokter 2
        $userDokter2 = User::create([
            'username' => 'dokter2',
            'password' => Hash::make('dokter123'),
            'nama_lengkap' => 'Dr. Siti Aminah',
            'email' => 'siti@puskesmas.com',
            'role' => 'dokter',
        ]);

        Dokter::create([
            'user_id' => $userDokter2->id,
            'spesialisasi' => 'Anak',
            'no_telepon' => '081234567891',
            'jadwal_praktik' => 'Senin-Jumat: 08:00-12:00',
            'status' => 'aktif',
        ]);

        // Create Pasien 1
        $userPasien1 = User::create([
            'username' => 'pasien1',
            'password' => Hash::make('pasien123'),
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'role' => 'pasien',
        ]);

        Pasien::create([
            'user_id' => $userPasien1->id,
            'no_rm' => 'RM00001',
            'nik' => '3201234567890001',
            'tanggal_lahir' => '1990-05-15',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_telepon' => '082345678901',
        ]);

        // Create Pasien 2
        $userPasien2 = User::create([
            'username' => 'pasien2',
            'password' => Hash::make('pasien123'),
            'nama_lengkap' => 'Ani Wijaya',
            'email' => 'ani@email.com',
            'role' => 'pasien',
        ]);

        Pasien::create([
            'user_id' => $userPasien2->id,
            'no_rm' => 'RM00002',
            'nik' => '3201234567890002',
            'tanggal_lahir' => '1985-08-20',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Sudirman No. 25',
            'no_telepon' => '082345678902',
        ]);

        // Create Obat
        $obats = [
            ['nama_obat' => 'Paracetamol 500mg', 'jenis' => 'Tablet', 'satuan' => 'Strip', 'stok' => 100, 'harga' => 5000],
            ['nama_obat' => 'Amoxicillin 500mg', 'jenis' => 'Kapsul', 'satuan' => 'Strip', 'stok' => 50, 'harga' => 15000],
            ['nama_obat' => 'OBH Combi', 'jenis' => 'Sirup', 'satuan' => 'Botol', 'stok' => 30, 'harga' => 25000],
            ['nama_obat' => 'Vitamin C 500mg', 'jenis' => 'Tablet', 'satuan' => 'Strip', 'stok' => 80, 'harga' => 8000],
            ['nama_obat' => 'Antasida', 'jenis' => 'Tablet', 'satuan' => 'Strip', 'stok' => 60, 'harga' => 10000],
            ['nama_obat' => 'Ibuprofen 400mg', 'jenis' => 'Tablet', 'satuan' => 'Strip', 'stok' => 40, 'harga' => 12000],
            ['nama_obat' => 'Cetirizine 10mg', 'jenis' => 'Tablet', 'satuan' => 'Strip', 'stok' => 45, 'harga' => 8000],
            ['nama_obat' => 'Omeprazole 20mg', 'jenis' => 'Kapsul', 'satuan' => 'Strip', 'stok' => 35, 'harga' => 20000],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}
