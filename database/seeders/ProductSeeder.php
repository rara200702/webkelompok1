<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'name' => 'Sofa Minimalis 3 Dudukan',
                'slug' => 'sofa-minimalis-3-dudukan',
                'description' => 'Sofa berbahan kain premium dengan bantalan empuk. Cocok untuk ruang tamu modern dengan warna netral yang mudah dipadukan.',
                'price' => 4500000,
                'stock' => 12,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Kursi Kerja Ergonomis',
                'slug' => 'kursi-kerja-ergonomis',
                'description' => 'Kursi kantor dengan sandaran lumbar dan sandaran tangan yang dapat disesuaikan untuk kenyamanan kerja seharian.',
                'price' => 1850000,
                'stock' => 20,
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Meja Makan Kayu Jati',
                'slug' => 'meja-makan-kayu-jati',
                'description' => 'Meja makan solid kayu jati untuk 6 orang. Finishing natural oil yang tahan lama dan mudah dirawat.',
                'price' => 6200000,
                'stock' => 8,
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Meja Kerja Compact',
                'slug' => 'meja-kerja-compact',
                'description' => 'Meja kerja dengan laci penyimpanan dan kabel management. Ideal untuk home office ruang terbatas.',
                'price' => 2100000,
                'stock' => 15,
                'is_featured' => false,
            ],
            [
                'category_id' => 3,
                'name' => 'Lemari Pakaian 4 Pintu',
                'slug' => 'lemari-pakaian-4-pintu',
                'description' => 'Lemari besar dengan cermin, gantungan, dan rak internal. Desain klasik dengan handle metal matte.',
                'price' => 5800000,
                'stock' => 6,
                'is_featured' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Rak Buku Industrial',
                'slug' => 'rak-buku-industrial',
                'description' => 'Rak besi dan kayu dengan 5 tingkat. Gaya industrial cocok untuk ruang kerja atau ruang baca.',
                'price' => 1450000,
                'stock' => 18,
                'is_featured' => false,
            ],
            [
                'category_id' => 4,
                'name' => 'Ranjang Queen Size',
                'slug' => 'ranjang-queen-size',
                'description' => 'Ranjang queen dengan headboard empuk dan rangka kayu solid. Termasuk slot penyimpanan di bawah.',
                'price' => 7200000,
                'stock' => 5,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Nakas 2 Laci',
                'slug' => 'nakas-2-laci',
                'description' => 'Meja samping tempat tidur dengan 2 laci. Ukuran compact dengan finishing walnut.',
                'price' => 890000,
                'stock' => 25,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
