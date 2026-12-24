<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LibraryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@perpus.local'],
            [
                'name' => 'Petugas Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'member_code' => 'ADM-001',
            ],
        );

        User::firstOrCreate(
            ['email' => 'member@perpus.local'],
            [
                'name' => 'Siswa Percobaan',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'member_code' => 'MBR-2026-001',
            ],
        );

        $category = Category::firstOrCreate(
            ['slug' => 'teknologi-informasi'],
            ['name' => 'Teknologi Informasi'],
        );

        Book::firstOrCreate(
            ['isbn' => '978-602-001-1'],
            [
                'category_id' => $category->id,
                'title' => 'Dasar Pemrograman Web Modern',
                'author' => 'Ahmad Wijaya',
                'publisher' => 'Informatika Press',
                'year' => 2024,
                'stock' => 2,
                'description' => 'Panduan lengkap membuat web dinamis.',
            ],
        );
    }
}
