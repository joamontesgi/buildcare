<?php

namespace Database\Seeders;

use App\Models\Matriculado;
use App\Support\AcademicPeriod;
use Illuminate\Database\Seeder;

class MatriculadoSeeder extends Seeder
{
    public const COUNT = 2000;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Matriculado::query()->delete();

        $periodos = AcademicPeriod::seedPeriods();
        $perPeriod = (int) ceil(self::COUNT / count($periodos));
        $remaining = self::COUNT;

        foreach ($periodos as $index => $periodo) {
            $count = $index === array_key_last($periodos)
                ? $remaining
                : min($perPeriod, $remaining);

            if ($count <= 0) {
                break;
            }

            Matriculado::factory()
                ->count($count)
                ->create(['periodo' => $periodo]);

            $remaining -= $count;
        }
    }
}