<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.test'],
            [
                'name' => 'Admin Perpustakaan',
                'nim' => 'ADMIN001',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@perpustakaan.test'],
            [
                'name' => 'Mahasiswa Uji',
                'nim' => '2401001',
                'phone' => '089876543210',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );

        $catPemrograman = Category::firstOrCreate(['name' => 'Pemrograman']);
        $catSistem = Category::firstOrCreate(['name' => 'Sistem Informasi']);

        Book::firstOrCreate(
            ['title' => 'Dasar Laravel untuk Pemula'],
            [
                'category_id' => $catPemrograman->id,
                'author' => 'Raka Pratama',
                'description' => 'Panduan praktis membangun aplikasi web dengan Laravel.',
                'stock' => 5,
            ]
        );

        Book::firstOrCreate(
            ['title' => 'Analisis & Desain Sistem Informasi'],
            [
                'category_id' => $catSistem->id,
                'author' => 'Nadia Kusuma',
                'description' => 'Konsep perancangan basis data dan alur sistem.',
                'stock' => 0,
            ]
        );
    }
}