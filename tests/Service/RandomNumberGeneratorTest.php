<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\RandomNumberGenerator;
use PHPUnit\Framework\TestCase;

final class RandomNumberGeneratorTest extends TestCase
{
    public function testGenerateReturnsRequestedCount(): void
    {
        $numbers = (new RandomNumberGenerator())->generate(50);

        self::assertCount(50, $numbers);
    }

    public function testGenerateStaysWithinBounds(): void
    {
        $numbers = (new RandomNumberGenerator())->generate(1000);

        self::assertGreaterThanOrEqual(1, min($numbers));
        self::assertLessThanOrEqual(6457, max($numbers));
    }

    public function testGenerateRejectsInvalidCount(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new RandomNumberGenerator())->generate(0);
    }
}