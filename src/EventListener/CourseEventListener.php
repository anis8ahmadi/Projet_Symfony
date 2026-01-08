<?php

namespace App\EventListener;

use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Review;
use App\Service\NotificationService;
// Temporarily disabled
// #[AsEntityListener(event: Events::postPersist, method: 'postPersist', entity: Course::class)]
// #[AsEntityListener(event: Events::postPersist, method: 'postPersistEnrollment', entity: Enrollment::class)]
// #[AsEntityListener(event: Events::postPersist, method: 'postPersistReview', entity: Review::class)]
// #[AsEntityListener(event: Events::postUpdate, method: 'postUpdateReview', entity: Review::class)]
class CourseEventListener
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    public function postPersist(Course $course, LifecycleEventArgs $event): void
    {
        // Notify when a new course is created
        $this->notificationService->notifyNewCourse($course);
    }

    public function postPersistEnrollment(Enrollment $enrollment, LifecycleEventArgs $event): void
    {
        // Notify when a student enrolls in a course
        $this->notificationService->notifyNewEnrollment($enrollment);
    }

    public function postPersistReview(Review $review, LifecycleEventArgs $event): void
    {
        // Update course average rating when a new review is added
        $course = $review->getCourse();
        $course->updateAverageRating();
        
        $entityManager = $event->getObjectManager();
        $entityManager->persist($course);
        $entityManager->flush();

        // Notify about the new review
        $this->notificationService->notifyNewReview($review);
    }

    public function postUpdateReview(Review $review, LifecycleEventArgs $event): void
    {
        // Update course average rating when a review is updated
        $course = $review->getCourse();
        $course->updateAverageRating();
        
        $entityManager = $event->getObjectManager();
        $entityManager->persist($course);
        $entityManager->flush();
    }
}