<?php

namespace App\Service;

use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Review;
use App\Entity\User;
use Psr\Log\LoggerInterface;

class NotificationService
{
    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    public function notifyNewEnrollment(Enrollment $enrollment): void
    {
        $course = $enrollment->getCourse();
        $student = $enrollment->getStudent();
        $teacher = $course->getTeacher();

        // Log the enrollment for now (could be extended to send emails)
        $this->logger->info('New enrollment', [
            'student' => $student->getEmail(),
            'course' => $course->getTitle(),
            'teacher' => $teacher->getEmail(),
            'date' => $enrollment->getEnrolledAt()->format('Y-m-d H:i:s')
        ]);

        // Future: Send email to teacher
        // $this->sendEnrollmentNotificationToTeacher($teacher, $student, $course);
    }

    public function notifyNewReview(Review $review): void
    {
        $course = $review->getCourse();
        $student = $review->getStudent();
        $teacher = $course->getTeacher();

        // Log the review
        $this->logger->info('New review', [
            'student' => $student->getEmail(),
            'course' => $course->getTitle(),
            'teacher' => $teacher->getEmail(),
            'rating' => $review->getRating(),
            'date' => $review->getCreatedAt()->format('Y-m-d H:i:s')
        ]);

        // Future: Send email to teacher
        // $this->sendReviewNotificationToTeacher($teacher, $student, $course, $review);
    }

    public function notifyNewCourse(Course $course): void
    {
        $teacher = $course->getTeacher();

        // Log the new course
        $this->logger->info('New course created', [
            'teacher' => $teacher->getEmail(),
            'course' => $course->getTitle(),
            'subject' => $course->getSubject()->getName(),
            'date' => $course->getCreatedAt()->format('Y-m-d H:i:s')
        ]);

        // Future: Notify interested students
        // $this->notifyStudentsOfNewCourse($course);
    }

    public function notifyUserRegistration(User $user): void
    {
        // Log the new user registration
        $this->logger->info('New user registration', [
            'email' => $user->getEmail(),
            'name' => $user->getFullName(),
            'role' => $user->isTeacher() ? 'teacher' : 'student',
            'date' => $user->getCreatedAt()->format('Y-m-d H:i:s')
        ]);

        // Future: Send welcome email
        // $this->sendWelcomeEmail($user);
    }

    // Future methods for email notifications
    /*
    private function sendEnrollmentNotificationToTeacher(User $teacher, User $student, Course $course): void
    {
        // Implementation for sending email notifications
    }

    private function sendReviewNotificationToTeacher(User $teacher, User $student, Course $course, Review $review): void
    {
        // Implementation for sending email notifications
    }

    private function sendWelcomeEmail(User $user): void
    {
        // Implementation for sending welcome email
    }

    private function notifyStudentsOfNewCourse(Course $course): void
    {
        // Implementation for notifying students of new courses in their areas of interest
    }
    */
}