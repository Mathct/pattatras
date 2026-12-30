<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\PattatrasConverter;
use App\Service\RandomNumberGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PattatrasController extends AbstractController
{
    private const DEFAULT_COUNT = 100;
    private const MAX_COUNT = 1000;

    #[Route('/', name: 'app_pattatras', methods: ['GET'])]
    public function index(Request $request, RandomNumberGenerator $generator, PattatrasConverter $converter): Response {
        // Une valeur absente ou non numérique est remplacée par la valeur par défaut.
        $count = filter_var(
            $request->query->get('count', ''),
            FILTER_VALIDATE_INT,
            ['options' => ['default' => self::DEFAULT_COUNT]],
        );
        $count = max(1, min($count, self::MAX_COUNT));

        $results = [];

        foreach ($generator->generate($count) as $number) {
            $results[] = [
                'number' => $number,
                'text' => $converter->convert($number),
            ];
        }

        return $this->render('pattatras/index.html.twig', [
            'count' => $count,
            'maxCount' => self::MAX_COUNT,
            'results' => $results,
        ]);
    }
}