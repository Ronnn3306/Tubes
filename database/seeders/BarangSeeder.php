<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'nama_barang' => 'Kalkulus Purcell Ed.9',
                // Kategori dihapus
                'deskripsi' => 'Buku semester lalu, kondisi masih sangat mulus.',
                'kondisi' => 'Bekas (Seperti Baru)',
                'pemilik' => 'Budi Santoso',
                'created_at' => now(),
            ],
            [
                'nama_barang' => 'Kalkulator Scientific',
                // Kategori dihapus
                'deskripsi' => 'Tombol on/off agak keras tapi fungsi normal.',
                'kondisi' => 'Bekas (Layak Pakai)',
                'pemilik' => 'Siti Aminah',
                'created_at' => now(),
            ],
            [
                'nama_barang' => 'Jas Almamater (L)',
                // Kategori dihapus
                'deskripsi' => 'Sudah tidak muat, baru dipakai 2 kali.',
                'kondisi' => 'Bekas (Bagus)',
                'pemilik' => 'Ahmad Dhani',
                'created_at' => now(),
            ],
            [
                'nama_barang' => 'Mouse Wireless Logitech',
                // Kategori dihapus
                'deskripsi' => 'Kelebihan beli, belum pernah dibuka.',
                'kondisi' => 'Baru',
                'pemilik' => 'Rina Nose',
                'created_at' => now(),
            ]
        ]);
    }
}