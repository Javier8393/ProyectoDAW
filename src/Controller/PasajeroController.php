<?php

namespace App\Controller;

use App\Entity\Pasajero;
use App\Form\PasajeroType;
use App\Repository\PasajeroRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/pasajero')]
class PasajeroController extends AbstractController
{
    // esta ruta mostrará la lista de todos los pasajeros, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/lista', name: 'app_pasajero_index', methods: ['GET'])]
    public function index(PasajeroRepository $pasajeroRepository): Response
    {
        return $this->render('pasajero/index.html.twig', [
            'pasajeros' => $pasajeroRepository->findAll(),
        ]);
    }

    // esta ruta permite crear nuevos pasajeros, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/new', name: 'app_pasajero_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pasajero = new Pasajero();
        $form = $this->createForm(PasajeroType::class, $pasajero);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pasajero);
            $entityManager->flush();

            return $this->redirectToRoute('app_pasajero_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pasajero/new.html.twig', [
            'pasajero' => $pasajero,
            'form' => $form,
            'ruta_cancelar' => 'app_pasajero_index',
        ]);
    }

    // esta ruta mostrará la informacion del pasajero
    #[IsGranted("ROLE_CHOFER")]
    #[Route('/{id}', name: 'app_pasajero_show', methods: ['GET'])]
    public function show(Pasajero $pasajero): Response
    {
        if (!$this->isGranted('ROLE_ENCARGADO')) {
            $vehiculo = $this->getUser()->getFurgoneta();
            if (!$vehiculo || ($vehiculo !== $pasajero->getFurgonetaM() && $vehiculo !== $pasajero->getFurgonetaT())) {
                throw $this->createAccessDeniedException();
            }
        }

        return $this->render('pasajero/show.html.twig', [
            'pasajero' => $pasajero,
        ]);
    }

    // esta ruta permitirá editar la informacion de todos los pasajeros, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/edit', name: 'app_pasajero_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pasajero $pasajero, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PasajeroType::class, $pasajero);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_pasajero_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pasajero/edit.html.twig', [
            'pasajero' => $pasajero,
            'form' => $form->createView(),
            'ruta_cancelar' => 'app_pasajero_index',
        ]);
    }

    // esta ruta eliminará al pasajero, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/eliminar', name: 'app_pasajero_delete', methods: ['POST'])]
    public function delete(Request $request, Pasajero $pasajero, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid($request->attributes->get('_route').$pasajero->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $entityManager->remove($pasajero);
        $entityManager->flush();

        return $this->redirectToRoute('app_pasajero_index', [], Response::HTTP_SEE_OTHER);
    }
}
