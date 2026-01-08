<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        $user = $this->getUser();

        if ($user->isAdmin()) {
            return $this->redirectToRoute('app_admin_dashboard');
        } elseif ($user->isTeacher()) {
            return $this->redirectToRoute('app_teacher_dashboard');
        } elseif ($user->isStudent()) {
            return $this->redirectToRoute('app_student_dashboard');
        }

        // Fallback to home if no specific role
        return $this->redirectToRoute('app_home');
    }
}