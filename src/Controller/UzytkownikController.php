<?php

namespace App\Controller;

use App\Entity\Strazak;
use App\Entity\Uzytkownik;
use App\Form\UzytkownikType;
use App\Repository\UzytkownikRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/uzytkownik')]
class UzytkownikController extends AbstractController
{
    #[Route('/', name: 'app_uzytkownik_index')]
    public function index(UzytkownikRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('uzytkownik/index.html.twig', [
            'uzytkownicy' => $repo->findAll(),
        ]);
    }

    #[Route('/nowy', name: 'app_uzytkownik_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $u = new Uzytkownik();
        $form = $this->createForm(UzytkownikType::class, $u);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plain = $form->get('plainPassword')->getData();
            $u->setHaslo($hasher->hashPassword($u, $plain));

            // Jeśli rola = strażak → utwórz encję Strazak
            if ($u->getRola() === 'strazak') {
                $strazak = new Strazak();
                $strazak->setUzytkownik($u);
                $strazak->setDostepnosc(false);
                $u->setStrazak($strazak);
                $em->persist($strazak);
            }

            $em->persist($u);
            $em->flush();

            $this->addFlash('success', 'Użytkownik został dodany.');
            return $this->redirectToRoute('app_uzytkownik_index');
        }

        return $this->render('uzytkownik/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/usun', name: 'app_uzytkownik_delete', methods: ['POST'])]
    public function delete(
        Uzytkownik $u,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $em->remove($u);
        $em->flush();
        $this->addFlash('success', 'Użytkownik został usunięty.');
        return $this->redirectToRoute('app_uzytkownik_index');
    }
}
