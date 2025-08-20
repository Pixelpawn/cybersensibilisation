<?php
namespace App\Controller;

use App\Form\LoginType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AuthController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(Request $request, AuthenticationUtils $authenticationUtils): Response
    {
        // Créer le formulaire
        $form = $this->createForm(LoginType::class);
        $form->handleRequest($request);

        // Récupérer l'erreur d'authentification, si elle existe
        $error = $authenticationUtils->getLastAuthenticationError();
        // Récupérer le dernier email saisi
        $lastUsername = $authenticationUtils->getLastUsername();

        // Récupérer les données soumises (sans accéder directement au CSRF)
        $formData = [];
        if ($form->isSubmitted() && $form->isValid()) {
            $formData = $form->getData(); // Contient email et password
            // Pas besoin d'accéder manuellement au CSRF, il est validé automatiquement
        }

        return $this->render('auth/index.html.twig', [
            'form' => $form->createView(),
            'last_username' => $lastUsername,
            'error' => $error,
            'form_data' => $formData,
        ]);
    }
}