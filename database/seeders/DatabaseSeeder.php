<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@sipustaka.test'],
            ['name' => 'Administrator', 'password' => \Illuminate\Support\Facades\Hash::make('password'), 'role' => 'admin']
        );
        \App\Models\User::updateOrCreate(
            ['email' => 'user@sipustaka.test'],
            ['name' => 'Anggota User', 'password' => \Illuminate\Support\Facades\Hash::make('password'), 'role' => 'user']
        );
        foreach ([
            ['Pemrograman Web', 'Robertus', 'Informatika', 2024, 8],
            ['Basis Data Modern', 'Andi Wijaya', 'Gramedia', 2023, 6],
            ['Algoritma dan Struktur Data', 'Nina Sari', 'Erlangga', 2022, 10],
            ['Jaringan Komputer', 'Budi Santoso', 'Andi', 2021, 5],
            ['Kecerdasan Buatan', 'Dewi Kusuma', 'Deepublish', 2025, 7],
        ] as [$judul, $penulis, $penerbit, $tahun, $stok]) {
            \Modules\Buku\Models\Buku::updateOrCreate(
                ['judul' => $judul],
                ['judul' => $judul, 'penulis' => $penulis, 'penerbit' => $penerbit, 'tahun_terbit' => $tahun, 'stok' => $stok]
            );
        }
    }
}
