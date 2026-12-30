<?php

namespace App\Controller;

use App\Entity\Trabajador;
use App\Form\TrabajadorType;
use App\Repository\TrabajadorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/trabajador')]
class TrabajadorController extends AbstractController
{
    // esta ruta mostrará la informacion de todos los trabajadores, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/lista', name: 'app_trabajador_index', methods: ['GET'])]
    public function index(TrabajadorRepository $trabajadorRepository): Response
    {
        return $this->render('trabajador/index.html.twig', [
            'trabajadores' => $trabajadorRepository->findAll(),

        ]);
    }

    #[IsGranted('ROLE_ENCARGADO')]
    #[Route('/new', name: 'app_trabajador_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_trabajador_edit', methods: ['GET', 'POST'])]
    public function guardar(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $hasher): Response
    {
        $nuevo = $request->attributes->get('_route') === 'app_trabajador_new';
        $trabajador = $nuevo ? new Trabajador() : $entityManager->find(Trabajador::class, $request->attributes->get('id'));
        if (!$trabajador) {
            throw $this->createNotFoundException();
        }

        $form = $this->createForm(TrabajadorType::class, $trabajador);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $password = $form->get('password')->getData();
            if ($password !== null && $password !== '') {
                $trabajador->setPassword($hasher->hashPassword($trabajador, $password));
            }
            if (!$nuevo && $form->get('furgoneta')->getData() !== null) {
                $trabajador->setFurgoneta($form->get('furgoneta')->getData());
            }
            $entityManager->persist($trabajador);
            $entityManager->flush();

            return $this->redirectToRoute('app_trabajador_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render($nuevo ? 'trabajador/new.html.twig' : 'trabajador/edit.html.twig', [
            'trabajador' => $trabajador,
            'form' => $form,
            'ruta_cancelar' => 'app_trabajador_index',
        ]);
    }

    // esta ruta mostrará la informacion del trabajador
    #[IsGranted("ROLE_CHOFER")]
    #[Route('/{id}', name: 'app_trabajador_show', methods: ['GET'])]
    public function show(Trabajador $trabajador): Response
    {
        if (!$this->isGranted('ROLE_ENCARGADO') && $trabajador !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('trabajador/show.html.twig', [
            'trabajador' => $trabajador,
        ]);
    }

    //esta ruta sera para eliminar un trabajador, solo podra usarla el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/eliminar', name: 'app_trabajador_delete', methods: ['POST'])]
    public function delete(Request $request, Trabajador $trabajador, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid($request->attributes->get('_route').$trabajador->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($trabajador->getRol() === 'Encargado') {
            throw $this->createAccessDeniedException();
        }

        $entityManager->remove($trabajador);
        $entityManager->flush();

        return $this->redirectToRoute('app_trabajador_index', [], Response::HTTP_SEE_OTHER);
    }

    //esta ruta sera para desasignar la furgoneta de un trabajador, solo podra usarla el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/desasignar', name: 'app_trabajador_desasignar', methods: ['POST'])]
    public function desasignarFurgoneta(Request $request, Trabajador $trabajador, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid($request->attributes->get('_route').$trabajador->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($trabajador->getRol() === 'Encargado') {
            throw $this->createAccessDeniedException();
        }

        $trabajador->setFurgoneta(null);
        $entityManager->flush();

        return $this->redirectToRoute('app_trabajador_index', [], Response::HTTP_SEE_OTHER);
    }

    #[IsGranted('ROLE_ENCARGADO')]
    #[Route('/furgonetas/rutas', name: 'app_trabajador_rutas', methods: ['GET'])]
    public function rutas(TrabajadorRepository $trabajadorRepository): Response
    {
        return $this->render('trabajador/rutas.html.twig', [
            'trabajadoresConInfo' => $trabajadorRepository->buscarTrabajadoresConFurgonetasYPasajeros(),
        ]);
    }
}
