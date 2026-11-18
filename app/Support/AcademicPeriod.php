<?php

namespace App\Support;

final class AcademicPeriod
{
    /**
     * Periodos académicos usados en rutas (ej. 2026_1) y en datos de prueba.
     *
     * @return list<string>
     */
    public static function seedPeriods(): array
    {
        return [
            '2022_1',
            '2022_2',
            '2023_1',
            '2023_2',
            '2024_1',
            '2024_2',
            '2025_1',
            '2025_2',
            '2026_1',
        ];
    }

    public static function fromYearAndSemester(int $anio, int $semestre): string
    {
        return $anio.'_'.$semestre;
    }

    public static function isValid(string $periodo): bool
    {
        return (bool) preg_match('/^\d{4}_[12]$/', $periodo);
    }
}