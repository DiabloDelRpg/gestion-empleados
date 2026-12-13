<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Nivel;

class NivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    foreach ([10000, 18000, 30000] as $salario) {
        Nivel::firstOrCreate(['salario' => $salario]);
    }
}
}
