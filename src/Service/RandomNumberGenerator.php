<?php

declare(strict_types=1);

namespace App\Service;

// Génère une suite de nombres aléatoires (doublons autorisés)

final class RandomNumberGenerator
{
    public const MIN = 1;
    public const MAX = 6457;

    public function generate(int $count): array
    {
        if ($count < 1) {
            throw new \InvalidArgumentException('Le nombre doit être supérieure ou égale à 1.');
        }

        $numbers = [];

        for ($i = 0; $i < $count; $i++) {
            $numbers[] = random_int(self::MIN, self::MAX);
        }

        return $numbers;
    }
}