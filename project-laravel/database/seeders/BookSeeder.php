<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fiksi = Category::firstOrCreate(['name' => 'Buku Fiksi']);
        $nonFiksi = Category::firstOrCreate(['name' => 'Non-Fiksi']);
        $pengembanganDiri = Category::firstOrCreate(['name' => 'Pengembangan Diri']);

        Product::create([
            'name' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'price' => 95000,
            'description' => 'Kisah inspiratif sepuluh anak dari sebuah sekolah di pedalaman Belitung yang bermimpi tinggi.',
            'category_id' => $fiksi->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Sebuah Seni untuk Bersikap Bodo Amat',
            'author' => 'Mark Manson',
            'price' => 88000,
            'description' => 'Pendekatan yang waras untuk menjalani kehidupan yang baik dengan memprioritaskan hal-hal yang benar-benar penting.',
            'category_id' => $pengembanganDiri->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Bumi',
            'author' => 'Tere Liye',
            'price' => 105000,
            'description' => 'Novel petualangan antar dunia yang mengikuti tiga sahabat remaja dengan kekuatan luar biasa.',
            'category_id' => $fiksi->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Sapiens: Riwayat Singkat Umat Manusia',
            'author' => 'Yuval Noah Harari',
            'price' => 175000,
            'description' => 'Menjelajahi sejarah manusia dari zaman batu hingga abad ke-21 melalui perspektif biologi, antropologi, dan sejarah.',
            'category_id' => $nonFiksi->id,
            'image' => null
        ]);
    }
}