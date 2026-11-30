<?php

namespace Database\Factories;

use App\Models\Matriculado;
use App\Support\AcademicPeriod;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matriculado>
 */
class MatriculadoFactory extends Factory
{
    protected $model = Matriculado::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = FakerFactory::create('es_CO');
        $sexo = $faker->randomElement(['M', 'F']);
        $genero = $sexo === 'M' ? 'MASCULINO' : 'FEMENINO';
        $documento = (string) $faker->unique()->numberBetween(1_000_000_000, 9_999_999_999);
        $login = 'u'.substr($documento, -8);
        $papa = $faker->randomFloat(2, 3, 5);
        $promedioActual = $faker->randomFloat(2, $papa, 5);
        $cupo = $faker->numberBetween(8, 22);
        $avance = $faker->randomFloat(2, 5, 100);

        return [
            'nombre_legal' => $faker->firstName($sexo === 'M' ? 'male' : 'female'),
            'apellido1_legal' => $faker->lastName(),
            'apellido2_legal' => $faker->lastName(),
            'documento' => $documento,
            'acceso' => $faker->randomElement(['ORDINARIO', 'ESPECIAL', 'REINGRESO', 'TRANSFERENCIA']),
            'subacceso' => $faker->randomElement(['REGULAR', 'NIVELATORIO', 'PRIMERA VEZ']),
            'edad' => $faker->numberBetween(16, 45),
            'sexo_legal' => $sexo,
            'genero' => $genero,
            'login' => $login,
            'correo' => $login.'@unal.edu.co',
            'estrato' => (string) $faker->numberBetween(1, 6),
            'pbm' => (string) $faker->numberBetween(0, 100),
            'matriculas' => (string) $faker->numberBetween(1, 12),
            'papa' => $papa,
            'promedio_actual' => $promedioActual,
            'cupo_creditos' => $cupo,
            'porcentaje_avance' => $avance,
            'periodo' => $faker->randomElement(AcademicPeriod::seedPeriods()),
            'tipcolegio' => $faker->randomElement(['OFICIAL', 'PRIVADO', 'OTRO']),
            'ano_terminacion_colegio' => (string) $faker->numberBetween(2010, 2025),
        ];
    }
}
