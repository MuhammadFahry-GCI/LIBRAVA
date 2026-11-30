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
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin LIBRAVA',
            'nim' => null,
            'email' => 'admin@librava.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['username' => 'anggota'], [
            'name' => 'Alya Pratama',
            'nim' => '240001',
            'email' => 'alya@librava.test',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        $novel = Category::firstOrCreate(['name' => 'Novel'], ['description' => 'Fiksi dan sastra']);
        $nonFiksi = Category::firstOrCreate(['name' => 'Non-fiksi'], ['description' => 'Pengetahuan dan pengembangan diri']);
        $sejarah = Category::firstOrCreate(['name' => 'Sejarah'], ['description' => 'Kisah dan catatan sejarah']);

        foreach ([
            [$novel, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 4],
            [$nonFiksi, 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 3],
            [$sejarah, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 2],
            [$novel, 'Pulang', 'Tere Liye', 'Republika', 2015, 5],
        ] as [$category, $title, $author, $publisher, $year, $stock]) {
            Book::firstOrCreate(['title' => $title], [
                'category_id' => $category->id,
                'author' => $author,
                'publisher' => $publisher,
                'published_year' => $year,
                'stock' => $stock,
            ]);
        }
    }
}
