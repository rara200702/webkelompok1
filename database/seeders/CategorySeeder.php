<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sofa & Kursi',
                'slug' => 'sofa-kursi',
                'description' => 'Koleksi sofa dan kursi nyaman untuk ruang tamu dan ruang kerja.',
            ],
            [
                'name' => 'Meja',
                'slug' => 'meja',
                'description' => 'Meja makan, meja kerja, dan meja rias dengan desain modern.',
            ],
            [
                'name' => 'Lemari & Rak',
                'slug' => 'lemari-rak',
                'description' => 'Solusi penyimpanan elegan untuk setiap ruangan.',
            ],
            [
                'name' => 'Tempat Tidur',
                'slug' => 'tempat-tidur',
                'description' => 'Ranjang dan furniture kamar tidur berkualitas.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
