<?php

declare(strict_types=1);

namespace App\Service;

// Convertit un nombre en texte selon les règles Pattatras

final class PattatrasConverter
{
    public function convert(int $number): string
    {
        $isMultipleOf3 = $number % 3 === 0;
        $isMultipleOf5 = $number % 5 === 0;

        // Le cas « multiple de 3 et de 5 » doit être testé en premier :
        // match s'arrête à la première condition vraie.
        return match (true) {
            $isMultipleOf3 && $isMultipleOf5 => 'Pattatras',
            $isMultipleOf3 => 'Patte',
            $isMultipleOf5 => 'Tatras',
            default => (string) $number,
        };
    }
}