<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PattatrasControllerTest extends WebTestCase
{
    #[DataProvider('urlProvider')]
    public function testPageDisplaysExpectedCount(string $url, int $expected): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertCount($expected, $crawler->filter('.results li'));
    }

    public static function urlProvider(): array
    {
        return [
            'par défaut' => ['/', 100],
            'quantité choisie' => ['/?count=5', 5],
            'négative' => ['/?count=-5', 1],
            'non numérique' => ['/?count=abc', 100],
            'trop grande' => ['/?count=999999999', 1000],
        ];
    }
}