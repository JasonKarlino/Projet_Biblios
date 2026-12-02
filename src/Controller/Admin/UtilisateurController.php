<?php

namespace App\Controller\Admin;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/utilisateur')]
final class UtilisateurController extends AbstractController
{
    #[Route('', name: 'app_admin_utilisateur_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository, Request $request): Response
    {
        $utilisateurs = Pagerfanta::createForCurrentPageWithMaxPerPage(
            new QueryAdapter($utilisateurRepository->createQueryBuilder('u')),
            $request->query->get('page', 1),
            10
        );

        return $this->render('admin/utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurs,
        ]);
    }

    #[Route('/new', name: 'app_admin_utilisateur_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_utilisateur_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Utilisateur $utilisateur, Request $request, EntityManagerInterface $entityManager): Response
    {
        if($utilisateur){
            $this->denyAccessUnlessGranted(attribute: 'ROLE_ADMIN', message: 'Vous n\'avez pas les droits pour modifier un utilisateur.');
        }

        $utilisateur ??= new Utilisateur();
        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_utilisateur_show', ['id' => $utilisateur->getId()]);
        }

        return $this->render('admin/utilisateur/edit.html.twig', [
            'form' => $form,
            'utilisateur' => $utilisateur,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_utilisateur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Utilisateur $utilisateur): Response
    {
        return $this->render('admin/utilisateur/show.html.twig', [
            'utilisateur' => $utilisateur,
        ]);
    }
}
