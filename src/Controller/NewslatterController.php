<?php

namespace App\Controller;

use App\Entity\Newslatter;
use App\Form\NewslatterType;
use App\Repository\NewslatterRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/newslatter')]
final class NewslatterController extends AbstractController
{
    #[Route(name: 'app_newslatter_index', methods: ['GET'])]
    public function index(NewslatterRepository $newslatterRepository): Response
    {
        return $this->render('newslatter/index.html.twig', [
            'newslatters' => $newslatterRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_newslatter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $newslatter = new Newslatter();
        $form = $this->createForm(NewslatterType::class, $newslatter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($newslatter);
            $entityManager->flush();

            return $this->redirectToRoute('app_newslatter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('newslatter/new.html.twig', [
            'newslatter' => $newslatter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_newslatter_show', methods: ['GET'])]
    public function show(Newslatter $newslatter): Response
    {
        return $this->render('newslatter/show.html.twig', [
            'newslatter' => $newslatter,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_newslatter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Newslatter $newslatter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(NewslatterType::class, $newslatter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_newslatter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('newslatter/edit.html.twig', [
            'newslatter' => $newslatter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_newslatter_delete', methods: ['POST'])]
    public function delete(Request $request, Newslatter $newslatter, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$newslatter->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($newslatter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_newslatter_index', [], Response::HTTP_SEE_OTHER);
    }
}
