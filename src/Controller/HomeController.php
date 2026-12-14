<?php

namespace App\Controller;

use App\Repository\CarRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'homepage')]
    public function index(CarRepository $repo): Response
    {
        return $this->render('home/index.html.twig', [
            'cars' => $repo->findBy([], ['id' => 'DESC'], 3),
        ]);
    }

    #[Route('/credits-photos', name: 'credits')]
    public function credits(): Response
    {
        return $this->render('home/credits.html.twig');
    }
}
