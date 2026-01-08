<?php

namespace App\EventListener;

use App\Entity\User;
use App\Service\NotificationService;
// Temporarily disabled
// #[AsEntityListener(event: Events::postPersist, method: 'postPersist', entity: User::class)]
class UserEventListener
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    public function postPersist(User $user, LifecycleEventArgs $event): void
    {
        // Notify when a new user registers
        $this->notificationService->notifyUserRegistration($user);
    }
}