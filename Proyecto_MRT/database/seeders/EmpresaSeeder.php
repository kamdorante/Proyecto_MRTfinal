<?php

namespace Database\Seeders;

use App\Models\Empresa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empresa::insert([
            'nombre' => 'Multirepuestos RT 2021 C.A',
            'propietario' => 'Royber Tovar',
            'ruc' => '12345678987',
            'porcentaje_impuesto' => '16',
            'abreviatura_impuesto' => 'IVA',
            'direccion' => 'Avenida Circunvalación Sur Barrio Chaguaramos II local 05 Acarigua. Estado Portuguesa.',
            'moneda_id' => 3
        ]);
    }
}
