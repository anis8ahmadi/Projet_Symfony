<?php

namespace App\EventListener;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

#[AsEntityListener(event: Events::postPersist, method: 'postPersist', entity: Review::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'postUpdate', entity: Review::class)]
class ReviewEventListener
{
    public function postPersist(Review $review, LifecycleEventArgs $event): void
    {
        $this->updateCourseRating($review, $event);
    }

    public function postUpdate(Review $review, LifecycleEventArgs $event): void
    {
        $this->updateCourseRating($review, $event);
    }

    private function updateCourseRating(Review $review, LifecycleEventArgs $event): void
    {
        $course = $review->getCourse();
        $course->updateAverageRating();
        
        $entityManager = $event->getObjectManager();
        $entityManager->persist($course);
        $entityManager->flush();
    }
}