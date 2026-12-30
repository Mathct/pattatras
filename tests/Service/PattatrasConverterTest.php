<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\PattatrasConverter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PattatrasConverterTest extends TestCase
{
    #[DataProvider('numberProvider')]
    public function testConvert(int $number, string $expected): void
    {
        $converter = new PattatrasConverter();

        self::assertSame($expected, $converter->convert($number));
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function numberProvider(): array
    {
        return [
            'borne minimale' => [1, '1'],
            'multiple de 3' => [3, 'Patte'],
            'multiple de 5' => [5, 'Tatras'],
            'multiple de 3 et 5' => [15, 'Pattatras'],
            'grand multiple de 3 et 5' => [6450, 'Pattatras'],
            'borne maximale' => [6457, '6457'],
        ];
    }
}