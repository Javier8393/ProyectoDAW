<?php

namespace App\Controller;

use App\Entity\Furgoneta;
use App\Form\FurgonetaType;
use App\Repository\FurgonetaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/furgoneta')]
class FurgonetaController extends AbstractController
{
    // esta ruta mostrará la informacion de todas los furgonetas, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/lista', name: 'app_furgoneta_index', methods: ['GET'])]
    public function index(FurgonetaRepository $furgonetaRepository): Response
    {
        return $this->render('furgoneta/index.html.twig', [
            'furgonetas' => $furgonetaRepository->findAll(),
        ]);
    }
    // esta ruta permite crear nuevas furgonetas, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/new', name: 'app_furgoneta_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $furgoneta = new Furgoneta();
        $form = $this->createForm(FurgonetaType::class, $furgoneta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($furgoneta);
            $entityManager->flush();

            return $this->redirectToRoute('app_furgoneta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('furgoneta/new.html.twig', [
            'furgoneta' => $furgoneta,
            'form' => $form,
            'ruta_cancelar' => 'app_furgoneta_index',
        ]);
    }
    // esta ruta mostrará la informacion de la furgoneta asignada al trabajador
    #[IsGranted("ROLE_CHOFER")]
    #[Route('/{id}', name: 'app_furgoneta_show', methods: ['GET'])]
    public function show(?Furgoneta $furgoneta = null): Response
    {
        $this->comprobarAsignacion($furgoneta);
        return $this->render('furgoneta/show.html.twig', [
            'furgoneta' => $furgoneta,
        ]);
    }
    // esta ruta mostrará la informacion de los pasajeros asignados a la furgoneta del trabajador
    #[IsGranted("ROLE_CHOFER")]
    #[Route('/{id}/pasajeros', name: 'app_furgoneta_pasajeros', methods: ['GET'])]
    public function pasajeros(?Furgoneta $furgoneta = null): Response
    {
        $this->comprobarAsignacion($furgoneta);
        // Accede a la colección única de pasajeros asignados a la furgoneta
        if ($furgoneta) {
            $pasajeros = $furgoneta->getPasajeros();

            return $this->render('furgoneta/pasajeros.html.twig', [
                'furgoneta' => $furgoneta,
                'pasajeros' => $pasajeros,
            ]);
        } else {
            return $this->render('furgoneta/pasajeros.html.twig', [
                'furgoneta' => $furgoneta,
            ]);
        }
    }
    // esta ruta mostrará la informacion de todas las rutas de la furgoneta
    #[IsGranted("ROLE_CHOFER")]
    #[Route('/{id}/rutas', name: 'app_furgoneta_rutas', methods: ['GET'])]
    public function rutas(?Furgoneta $furgoneta = null): Response
    {
        $this->comprobarAsignacion($furgoneta);
        if ($furgoneta) {
            // Obtén los pasajeros de la mañana y de la tarde
            $pasajerosM = $furgoneta->getPasajerosM();
            $pasajerosT = $furgoneta->getPasajerosT();

            // Agrupa los pasajeros por rutas para cada turno
            $rutasManana = $this->agruparPasajerosPorRuta($pasajerosM, 'M');
            $rutasTarde = $this->agruparPasajerosPorRuta($pasajerosT, 'T');

            return $this->render('furgoneta/rutas.html.twig', [
                'furgoneta' => $furgoneta,
                'rutasManana' => $rutasManana,
                'rutasTarde' => $rutasTarde,
            ]);
        } else {
            return $this->render('furgoneta/rutas.html.twig', [
                'furgoneta' => $furgoneta,
            ]);
        }
    }
    // esta ruta permite editar la informacion de todas los furgonetas, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/edit', name: 'app_furgoneta_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Furgoneta $furgoneta, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FurgonetaType::class, $furgoneta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_furgoneta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('furgoneta/edit.html.twig', [
            'furgoneta' => $furgoneta,
            'form' => $form->createView(),
            'ruta_cancelar' => 'app_furgoneta_index',
        ]);
    }
    // esta ruta eliminará la informacion de todas los furgonetas, solo podra acceder el Encargado
    #[IsGranted("ROLE_ENCARGADO")]
    #[Route('/{id}/eliminar', name: 'app_furgoneta_delete', methods: ['POST'])]
    public function delete(Request $request, Furgoneta $furgoneta, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid($request->attributes->get('_route').$furgoneta->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $furgoneta->desasignarPasajeros();
        $furgoneta->getTrabajador()?->setFurgoneta(null);
        $entityManager->remove($furgoneta);
        $entityManager->flush();

        return $this->redirectToRoute('app_furgoneta_index', [], Response::HTTP_SEE_OTHER);
    }

    private function comprobarAsignacion(?Furgoneta $furgoneta): void
    {
        if (!$this->isGranted('ROLE_ENCARGADO') && $furgoneta !== $this->getUser()->getFurgoneta()) {
            throw $this->createAccessDeniedException();
        }
    }

    private function agruparPasajerosPorRuta($pasajeros, $turno = 'M')
    {
        $rutas = [];
        foreach ($pasajeros as $pasajero) {
            $ruta = $turno === 'M' ? $pasajero->getRutaM() : $pasajero->getRutaT();

            if (!isset($rutas[$ruta])) {
                $rutas[$ruta] = [];
            }
            $rutas[$ruta][] = $pasajero;
        }

        foreach ($rutas as &$ruta) {
            usort($ruta, function ($a, $b) use ($turno) {
                $horaA = $turno === 'M' ? $a->getHorarioM() : $a->getHorarioT();
                $horaB = $turno === 'M' ? $b->getHorarioM() : $b->getHorarioT();

                return $horaA <=> $horaB;
            });
        }

        return $rutas;
    }
}
