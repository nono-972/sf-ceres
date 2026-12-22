<?php

namespace App\Controller;

use App\Entity\JournalPapier;
use App\Form\JournalPapierType;
use App\Repository\JournalPapierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/journal_papier/')]
final class JournalPapierController extends AbstractController
{
    #[Route(name: 'app_journal_papier_index', methods: ['GET'])]
    public function index(JournalPapierRepository $journalPapierRepository): Response
    {
        return $this->render('journal_papier/index.html.twig', [
            'journal_papiers' => $journalPapierRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_journal_papier_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $journalPapier = new JournalPapier();
        $form = $this->createForm(JournalPapierType::class, $journalPapier);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($journalPapier);
            $entityManager->flush();

            return $this->redirectToRoute('app_journal_papier_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('journal_papier/new.html.twig', [
            'journal_papier' => $journalPapier,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_journal_papier_show', methods: ['GET'])]
    public function show(JournalPapier $journalPapier): Response
    {
        return $this->render('journal_papier/show.html.twig', [
            'journal_papier' => $journalPapier,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_journal_papier_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, JournalPapier $journalPapier, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(JournalPapierType::class, $journalPapier);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_journal_papier_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('journal_papier/edit.html.twig', [
            'journal_papier' => $journalPapier,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_journal_papier_delete', methods: ['POST'])]
    public function delete(Request $request, JournalPapier $journalPapier, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$journalPapier->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($journalPapier);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_journal_papier_index', [], Response::HTTP_SEE_OTHER);
    }
}
