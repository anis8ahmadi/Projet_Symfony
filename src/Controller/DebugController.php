<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class DebugController extends AbstractController
{
    #[Route('/debug/csrf', name: 'app_debug_csrf')]
    public function debugCsrf(CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $token = $csrfTokenManager->getToken('authenticate');
        
        return new Response(
            '<h1>Debug CSRF</h1>' .
            '<p><strong>Token:</strong> ' . $token->getValue() . '</p>' .
            '<p><strong>Session ID:</strong> ' . session_id() . '</p>' .
            '<p><strong>APP_SECRET:</strong> ' . ($_ENV['APP_SECRET'] ?? 'NOT SET') . '</p>' .
            '<p><a href="' . $this->generateUrl('app_login') . '">Go to Login</a></p>'
        );
    }
}