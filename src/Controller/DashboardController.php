<?php

namespace App\Controller;

use App\Repository\StrazakRepository;
use App\Repository\ZdarzenieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        StrazakRepository $strazakRepo,
        ZdarzenieRepository $zdarzenieRepo
    ): Response {
        $wszyscy  = $strazakRepo->findAll();
        $dostepni = $strazakRepo->findBy(['dostepnosc' => true]);

        $ostatnie = $zdarzenieRepo->findBy(
            [],
            ['data' => 'DESC'],
            5
        );

        $aktywne = $zdarzenieRepo->findBy(
            ['status' => ['nowe', 'w_drodze', 'na_miejscu']],
        );

        return $this->render('dashboard/index.html.twig', [
            'liczbaStrazakow'   => count($wszyscy),
            'liczbaDostepnych'  => count($dostepni),
            'ostatnieZdarzenia' => $ostatnie,
            'liczbaAktywnych'   => count($aktywne),
        ]);
    }
}
