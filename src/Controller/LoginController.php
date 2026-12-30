<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class LoginController extends AbstractController
{
    #[Route('/', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Comprobar si el usuario ya está autenticado y redirigir si es necesario
        /** @var \App\Entity\Trabajador|null $user */
        $user = $this->getUser();
        if ($user) {
            return $this->redirectToRoute('app_furgoneta_pasajeros', [
                'id' => $user->getFurgoneta()?->getId() ?? 'null',
            ]);
        }

        // Obtener el error de autenticación, si lo hay
        $error = $authenticationUtils->getLastAuthenticationError();

        // Último nombre de usuario introducido por el usuario
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('login/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout', methods: ['POST'])]
    public function logout(): void
    {
        // Este método está vacío ya que Symfony manejará el cierre de sesión automáticamente
    }

    #[Route('/acceso-denegado', name: 'error_acceso_denegado')]
    public function accessDenied(): Response
    {
        return $this->render('acceso_denegado.html.twig', [], new Response(status: Response::HTTP_FORBIDDEN));
    }
}
