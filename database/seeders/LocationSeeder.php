<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Location::create([
            'name' => 'Taichan Keun - Pusat',
            'address' => 'Jl. Kebagusan Raya No. 123, Jakarta Selatan',
            'google_maps_url' => 'https://maps.google.com/?q=Taichan+Keun+Pusat',
            'is_active' => true,
        ]);

        \App\Models\Location::create([
            'name' => 'Taichan Keun - Cabang 1',
            'address' => 'Jl. Margonda Raya No. 456, Depok',
            'google_maps_url' => 'https://maps.google.com/?q=Taichan+Keun+Depok',
            'is_active' => true,
        ]);
    }
}
