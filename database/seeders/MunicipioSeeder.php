<?php

namespace Database\Seeders;

use App\Models\Municipio;
use App\Models\Departamento;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MunicipioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $municipios = [
            'Cordoba' => ['Monteria', 'Cerete'],
            'Antioquia' => ['Medellin', 'Envigado'],
            'Santander' => ['Bucaramanga', 'Floridablanca'],
            'Bolivar' => ['Cartagena', 'Magangue'],
            'Cundinamarca' => ['Bogota', 'Soacha'],
        ];
        foreach ($municipios as $nombreDepartamento => $listaMunicipios) {
            $departamento = Departamento::where('nombre', $nombreDepartamento)->first();

            if ($departamento) {
                foreach ($listaMunicipios as $nombreMunicipio) {
                    Municipio::create([
                        'departamento_id' => $departamento->id,
                        'nombre' => $nombreMunicipio,
                    ]);
                }
            }
        }

    }
}
