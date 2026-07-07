<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DpOption;

class DpOptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            ['label' => 'Full Payment (Lunas)', 'percentage' => 100],
            ['label' => 'DP 50%', 'percentage' => 50],
            ['label' => 'DP 30%', 'percentage' => 30],
        ];

        foreach ($options as $opt) {
            DpOption::create($opt);
        }
    }
}
