<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket Pre-Wedding',
                'base_price' => 1500000,
                'description' => 'Sesi foto pre-wedding outdoor selama 4 jam. Termasuk 50 foto editan profesional, cetak album 10R, dan 1 video cinematic pendek.',
                'edited_photo_limit' => 50
            ],
            [
                'name' => 'Paket Wedding Premium',
                'base_price' => 4500000,
                'description' => 'Dokumentasi resepsi dan akad nikah seharian (up to 12 jam). 2 fotografer, 1 videografer. Free drone shoot dan album eksklusif.',
                'edited_photo_limit' => 150
            ],
            [
                'name' => 'Paket Wisuda/Graduation',
                'base_price' => 750000,
                'description' => 'Sesi foto wisuda indoor/outdoor 2 jam. Maksimal 5 orang. Termasuk 15 foto retouching.',
                'edited_photo_limit' => 15
            ],
            [
                'name' => 'Paket Keluarga (Family Portrait)',
                'base_price' => 1000000,
                'description' => 'Sesi studio atau outdoor santai bersama keluarga. Termasuk bingkai foto ukuran 12R dan softcopy seluruh file.',
                'edited_photo_limit' => 30
            ]
        ];

        foreach ($packages as $pkg) {
            Package::create($pkg);
        }
    }
}
