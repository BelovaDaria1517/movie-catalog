<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    private $movies = [
        ['id' => 1, 'title' => 'Начало', 'year' => 2010, 'description' => 'Вор, который крадет корпоративные секреты с помощью технологии обмена снами.'],
        ['id' => 2, 'title' => 'Побег из Шоушенка', 'year' => 1994, 'description' => 'Двое заключенных сближаются на протяжении многих лет, находя утешение и искупление.'],
        ['id' => 3, 'title' => 'Темный рыцарь', 'year' => 2008, 'description' => 'Бэтмен сталкивается с Джокером, криминальным гением, сеющим хаос в Готэме.'],
        ['id' => 4, 'title' => 'Криминальное чтиво', 'year' => 1994, 'description' => 'Жизни двух наемных убийц, боксера, гангстера и его жены переплетаются.'],
        ['id' => 5, 'title' => 'Форрест Гамп', 'year' => 1994, 'description' => 'История жизни Форреста Гампа, простого человека, ставшего свидетелем ключевых событий американской истории.'],
    ];

    #[Route('/movies', name: 'movies_index')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies
        ]);
    }

    #[Route('/movies/{id}', name: 'movies_show')]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }

        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie
        ]);
    }

    #[Route('/movies/random', name: 'movies_random')]
    public function random(): Response
    {
        $randomMovie = $this->movies[array_rand($this->movies)];
        
        return $this->render('movie/show.html.twig', [
            'movie' => $randomMovie
        ]);
    }
}