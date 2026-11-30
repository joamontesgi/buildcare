<?php

namespace App\Support;

final class ColombianCedula
{
    public static function normalize(string $documento): string
    {
        return preg_replace('/\D+/', '', $documento) ?? '';
    }

    public static function isValid(string $documento): bool
    {
        $digits = self::normalize($documento);

        return (bool) preg_match('/^\d{10}$/', $digits);
    }
}