<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AddOn;

class AddOnSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            ['name' => 'Cetak Album 12R', 'price' => 250000],
            ['name' => 'Drone Shoot', 'price' => 500000],
            ['name' => 'Penambahan Jam (1 Jam)', 'price' => 300000],
            ['name' => 'Fotografer Tambahan', 'price' => 750000],
        ];

        foreach ($addons as $addon) {
            AddOn::create($addon);
        }
    }
}
