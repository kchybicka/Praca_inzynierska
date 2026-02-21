<?php

namespace App\Controller;

use App\Entity\Hydrant;
use App\Form\HydrantType;
use App\Repository\HydrantRepository;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/hydrant')]
class HydrantController extends AbstractController
{
    #[Route('/', name: 'app_hydrant_index')]
    public function index(HydrantRepository $repo): Response
    {
        return $this->render('hydrant/index.html.twig', [
            'hydranty' => $repo->findAll(),
        ]);
    }

    #[Route('/nowy', name: 'app_hydrant_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $hydrant = new Hydrant();
        $form = $this->createForm(HydrantType::class, $hydrant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($hydrant);
            $em->flush();

            $this->addFlash('success', 'Hydrant został dodany.');
            return $this->redirectToRoute('app_hydrant_index');
        }

        return $this->render('hydrant/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/mapa', name: 'app_hydrant_map')]
    public function map(Connection $conn): Response
    {
        $zdarzenia = $conn->fetchAllAssociative(
            'SELECT id, typ_zdarzenia, DATE_FORMAT(data, "%d.%m.%Y %H:%i") as data,
                szerokosc_geograficzna, dlugosc_geograficzna, status, adres, opis
             FROM zdarzenie ORDER BY data DESC'
        );

        $hydranty = $conn->fetchAllAssociative(
            'SELECT id, szerokosc_geograficzna, dlugosc_geograficzna FROM hydrant'
        );

        return $this->render('zdarzenie/mapa.html.twig', [
            'zdarzenia' => $zdarzenia,
            'hydranty'  => $hydranty,
        ]);
    }

    #[Route('/api/lista', name: 'app_hydrant_api_list', methods: ['GET'])]
    public function apiList(HydrantRepository $repo): JsonResponse
    {
        $hydranty = $repo->findAll();
        $data = [];

        foreach ($hydranty as $h) {
            $data[] = [
                'id'  => $h->getId(),
                'lat' => (float) $h->getSzerokoscGeograficzna(),
                'lng' => (float) $h->getDlugoscGeograficzna(),
            ];
        }

        return $this->json($data);
    }
}
