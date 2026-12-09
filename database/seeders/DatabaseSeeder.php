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
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Veronika',
            'email' => 'user@mail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $fiksi = Category::create(['name' => 'Fiksi']);
        $tek = Category::create(['name' => 'Teknologi']);

        Book::create(['category_id' => $fiksi->id, 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'stock' => 5, 'description' => 'Novel inspiratif.']);
        Book::create(['category_id' => $tek->id, 'title' => 'Belajar Laravel', 'author' => 'Penulis A', 'stock' => 3, 'description' => 'Panduan Laravel.']);
    }
}
