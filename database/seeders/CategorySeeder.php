<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sate',
                'slug' => 'sate',
                'description' => 'Berbagai pilihan sate taichan dan sate kulit yang lezat',
            ],
            [
                'name' => 'Paket',
                'slug' => 'paket',
                'description' => 'Paket hemat nasi dan mie dengan sate taichan',
            ],
            [
                'name' => 'Extra',
                'slug' => 'extra',
                'description' => 'Tambahan pelengkap untuk pesanan kamu',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
