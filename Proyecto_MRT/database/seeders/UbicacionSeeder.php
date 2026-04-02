<?php

namespace Database\Seeders;

use App\Models\Ubicacione;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UbicacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ubicacione::insert([
            [
                'nombre' => 'Estante 1',
            ],
            [
                'nombre' => 'Estante 2',
            ],
            [
                'nombre' => 'Estante 3',
            ],
            [
                'nombre' => 'ALmacen',
            ],
        ]);
    }
}
