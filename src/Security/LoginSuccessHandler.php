<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private RouterInterface $router
    ) {
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): RedirectResponse
    {
        $user = $token->getUser();
        
        if (!$user instanceof User) {
            return new RedirectResponse($this->router->generate('app_home'));
        }

        // Redirect based on user role
        if ($user->isAdmin()) {
            return new RedirectResponse($this->router->generate('app_admin_dashboard'));
        } elseif ($user->isTeacher()) {
            return new RedirectResponse($this->router->generate('app_teacher_dashboard'));
        } elseif ($user->isStudent()) {
            return new RedirectResponse($this->router->generate('app_student_dashboard'));
        }

        return new RedirectResponse($this->router->generate('app_home'));
    }
}