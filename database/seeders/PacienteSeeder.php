<?php

namespace Database\Seeders;

use App\Models\Genero;
use App\Models\Paciente;
use App\Models\Municipio;
use Faker\Factory as Faker;
use App\Models\Departamento;
use App\Models\TipoDocumento;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('es_CO');
        $departamentos = Departamento::all();
        $pacientes = [];

        for ($i = 0; $i < 5; $i++) {
            $departamento = $departamentos->random();
            $municipio= Municipio::where('departamento_id', $departamento->id)->inRandomOrder()->first();

            $pacientes[] = [
                'tipo_documento_id' => TipoDocumento::all()->random()->id,
                'numero_documento' => rand(10000000, 99999999),
                'nombre1' => $faker->firstName(),
                'nombre2' => $faker->optional()->firstName(),
                'apellido1' => $faker->lastName(),
                'apellido2' => $faker->optional()->lastName(),
                'genero_id' => Genero::all()->random()->id,
                'departamento_id' => $departamento->id,
                'municipio_id' => $municipio->id,
                'correo' => $faker->unique()->safeEmail(),
            ];
        }

        foreach ($pacientes as $paciente) {
            Paciente::create($paciente);
        }

    }
}
