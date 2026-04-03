<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $sate = Category::where('slug', 'sate')->first();
        $paket = Category::where('slug', 'paket')->first();
        $extra = Category::where('slug', 'extra')->first();

        $menus = [
            [
                'category_id' => $sate->id,
                'name' => 'Sate Taichan',
                'slug' => 'sate-taichan',
                'description' => 'Sate ayam bumbu taichan pedas yang juicy dan lezat. Dibakar sempurna dengan bumbu rahasia.',
                'price' => 2000,
                'unit' => 'tusuk',
                'is_available' => true,
            ],
            [
                'category_id' => $sate->id,
                'name' => 'Sate Kulit',
                'slug' => 'sate-kulit',
                'description' => 'Sate kulit ayam crispy yang renyah diluar dan kenyal didalam. Favorit pelanggan!',
                'price' => 2000,
                'unit' => 'tusuk',
                'is_available' => true,
            ],
            [
                'category_id' => $sate->id,
                'name' => 'Taichan Crispy',
                'slug' => 'taichan-crispy',
                'description' => 'Sate taichan dengan lapisan tepung crispy yang renyah. Sensasi baru makan sate!',
                'price' => 3000,
                'unit' => 'tusuk',
                'is_available' => true,
            ],
            [
                'category_id' => $paket->id,
                'name' => 'Miechan (Mie Sambal Taichan)',
                'slug' => 'miechan',
                'description' => 'Mie goreng spesial dengan sambal taichan pedas, dilengkapi telur dan sate. Kombo mantap!',
                'price' => 15000,
                'unit' => 'porsi',
                'is_available' => true,
            ],
            [
                'category_id' => $paket->id,
                'name' => 'Paket Nasi Taichan',
                'slug' => 'paket-nasi-taichan',
                'description' => 'Nasi putih hangat dengan sate taichan, sambal, dan lalapan segar. Paket lengkap!',
                'price' => 15000,
                'unit' => 'porsi',
                'is_available' => true,
            ],
            [
                'category_id' => $paket->id,
                'name' => 'Paket Mie Taichan',
                'slug' => 'paket-mie-taichan',
                'description' => 'Mie goreng/rebus dengan sate taichan dan sambal. Porsi besar, harga bersahabat!',
                'price' => 15000,
                'unit' => 'porsi',
                'is_available' => true,
            ],
            [
                'category_id' => $extra->id,
                'name' => 'Extra Sambal',
                'slug' => 'extra-sambal',
                'description' => 'Sambal taichan pedas khas Taichan Keun. Bikin nagih!',
                'price' => 3000,
                'unit' => 'porsi',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
