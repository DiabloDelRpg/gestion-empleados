<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    foreach (['Desarrollador', 'Analista', 'Diseñador', 'Gerente'] as $nombre) {
        Cargo::firstOrCreate(['nombre_cargo' => $nombre]);
    }
}
}
