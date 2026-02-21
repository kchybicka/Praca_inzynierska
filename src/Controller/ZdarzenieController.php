<?php

namespace App\Controller;

use App\Entity\Zdarzenie;
use App\Form\ZdarzenieType;
use App\Repository\ZdarzenieRepository;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/zdarzenie')]
class ZdarzenieController extends AbstractController
{
    #[Route('/', name: 'app_zdarzenie_index')]
    public function index(ZdarzenieRepository $repo): Response
    {
        $zdarzenia = $repo->findBy([], ['data' => 'DESC']);
        return $this->render('zdarzenie/index.html.twig', [
            'zdarzenia' => $zdarzenia,
        ]);
    }

    #[Route('/nowe', name: 'app_zdarzenie_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        \App\Repository\StrazakRepository $strazakRepo
    ): Response {
        $zdarzenie = new Zdarzenie();
        $form = $this->createForm(ZdarzenieType::class, $zdarzenie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Zapisz zdarzenie
            $em->persist($zdarzenie);
            $em->flush(); // potrzebujemy ID zdarzenia przed CzasTrwania

            // Pobierz wybranych strażaków z POST
            $wybrani = $request->request->all('strazacy') ?? [];

            if (!empty($wybrani)) {
                $czasTrwania = new \App\Entity\CzasTrwania();
                $czasTrwania->setZdarzenie($zdarzenie);
                $czasTrwania->setPoczatekZdarzenia(new \DateTime());
                $em->persist($czasTrwania);
                $em->flush(); // potrzebujemy ID CzasTrwania

                foreach ($wybrani as $strazakId) {
                    $strazak = $strazakRepo->find((int) $strazakId);
                    if (!$strazak) continue;

                    $rozm = new \App\Entity\RozmieszczenieStrazakow();
                    $rozm->setCzasTrwania($czasTrwania);
                    $rozm->setStrazak($strazak);
                    $em->persist($rozm);
                }
                $em->flush();
            }

            $this->addFlash('success', 'Zdarzenie zostało zapisane.');
            return $this->redirectToRoute('app_zdarzenie_index');
        }

        $wszyscyStrazacy = $strazakRepo->findBy([], ['id' => 'ASC']);

        return $this->render('zdarzenie/new.html.twig', [
            'form'            => $form->createView(),
            'wszyscyStrazacy' => $wszyscyStrazacy,
        ]);
    }

    #[Route('/{id}', name: 'app_zdarzenie_show')]
    public function show(Zdarzenie $zdarzenie, Connection $conn): Response
    {
        $rows = $conn->fetchAllAssociative(
            'SELECT DISTINCT
            u.imie, u.nazwisko, u.email,
            ct.poczatek_zdarzenia,
            ct.koniec_zdarzenia
         FROM czastrwania ct
         JOIN rozmieszczeniestrazakow rs ON rs.ID_Czasu_trwania = ct.id
         JOIN strazak s                 ON s.id = rs.ID_Strazaka
         JOIN uzytkownik u              ON u.id = s.ID_uzytkownika
         WHERE ct.ID_zdarzenia = :id
         ORDER BY ct.poczatek_zdarzenia ASC',
            ['id' => $zdarzenie->getId()]
        );

        // Zamień stringi na DateTime + oblicz czas akcji w PHP
        $strazacy = array_map(function (array $row): array {
            $pocz = new \DateTime($row['poczatek_zdarzenia']);
            $kon  = $row['koniec_zdarzenia'] ? new \DateTime($row['koniec_zdarzenia']) : null;

            $row['poczatek_dt'] = $pocz;
            $row['koniec_dt']   = $kon;
            $row['czas_min']    = $kon ? (int) round(($kon->getTimestamp() - $pocz->getTimestamp()) / 60) : null;

            return $row;
        }, $rows);

        return $this->render('zdarzenie/show.html.twig', [
            'zdarzenie' => $zdarzenie,
            'strazacy'  => $strazacy,
        ]);
    }



    #[Route('/{id}/status', name: 'app_zdarzenie_status', methods: ['POST'])]
    public function updateStatus(
        Zdarzenie $zdarzenie,
        Request $request,
        EntityManagerInterface $em,
        \App\Repository\CzasTrwaniaRepository $czasRepo
    ): JsonResponse {
        $data   = json_decode($request->getContent(), true) ?? [];
        $status = $data['status'] ?? null;

        if (!in_array($status, ['nowe', 'w_drodze', 'na_miejscu', 'zakonczone', 'anulowane'], true)) {
            return $this->json(['success' => false, 'message' => 'Nieprawidłowy status'], 400);
        }

        $zdarzenie->setStatus($status);

        // Ustaw koniec_zdarzenia gdy akcja się kończy
        if (in_array($status, ['zakonczone', 'anulowane'], true)) {
            foreach ($zdarzenie->getCzasyTrwania() as $czas) {
                if ($czas->getKoniecZdarzenia() === null) {
                    $czas->setKoniecZdarzenia(new \DateTime());
                    $em->persist($czas);
                }
            }
        }

        // Wyczyść koniec jeśli cofamy status
        if (in_array($status, ['nowe', 'w_drodze', 'na_miejscu'], true)) {
            foreach ($zdarzenie->getCzasyTrwania() as $czas) {
                $czas->setKoniecZdarzenia(null);
                $em->persist($czas);
            }
        }

        $em->flush();
        return $this->json(['success' => true]);
    }


    #[Route('/mapa', name: 'app_zdarzenie_mapa')]
    public function mapa(Connection $conn): Response
    {
        $zdarzenia = $conn->fetchAllAssociative(
            'SELECT id, typ_zdarzenia, DATE_FORMAT(data, "%d.%m.%Y %H:%i") as data,
                szerokosc_geograficzna, dlugosc_geograficzna, status, adres, opis
             FROM Zdarzenie ORDER BY data DESC'
        );

        $hydranty = $conn->fetchAllAssociative(
            'SELECT id, szerokosc_geograficzna, dlugosc_geograficzna FROM Hydrant'
        );

        return $this->render('zdarzenie/mapa.html.twig', [
            'zdarzenia' => $zdarzenia,
            'hydranty'  => $hydranty,
        ]);
    }

    #[Route('/{id}/usun', name: 'app_zdarzenie_delete', methods: ['POST'])]
    public function delete(
        Zdarzenie $zdarzenie,
        EntityManagerInterface $em
    ): Response {
        $em->remove($zdarzenie);
        $em->flush();

        $this->addFlash('success', 'Zdarzenie zostało usunięte.');
        return $this->redirectToRoute('app_zdarzenie_index');
    }

}
