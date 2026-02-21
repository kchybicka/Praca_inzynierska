<?php

namespace App\Controller;

use App\Entity\Strazak;
use App\Repository\StrazakRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/strazak')]
class StrazakController extends AbstractController
{
    #[Route('/dostepni', name: 'app_strazak_available')]
    public function available(StrazakRepository $repo): Response
    {
        $strazacy = $repo->findBy(
            [],
            ['id' => 'ASC']
        );

        return $this->render('strazak/available.html.twig', [
            'strazacy' => $strazacy,
        ]);
    }

    #[Route('/dostepnosc/zmien', name: 'app_strazak_toggle', methods: ['POST'])]
    public function toggleAvailability(
        EntityManagerInterface $em
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user || !$user->getStrazak()) {
            return new JsonResponse(['success' => false], 403);
        }

        /** @var Strazak $strazak */
        $strazak = $user->getStrazak();
        $strazak->setDostepnosc(!$strazak->isDostepnosc());
        $em->flush();

        return $this->json([
            'success' => true,
            'dostepnosc' => $strazak->isDostepnosc(),
        ]);
    }
}
