<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Csrf\Exception\InvalidCsrfTokenException;

#[AsEventListener(event: KernelEvents::EXCEPTION)]
class CsrfExceptionListener
{
    public function __construct(
        private RouterInterface $router
    ) {
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        
        if ($exception instanceof InvalidCsrfTokenException) {
            $request = $event->getRequest();
            
            // If it's a login attempt, redirect back to login with error message
            if ($request->getPathInfo() === '/login' && $request->isMethod('POST')) {
                $session = $request->getSession();
                $session->getFlashBag()->add('error', 'Le formulaire a expiré pour des raisons de sécurité. Veuillez réessayer.');
                
                $response = new RedirectResponse($this->router->generate('app_login'));
                $event->setResponse($response);
            }
        }
    }
}