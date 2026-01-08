<?php

namespace App\Service;

use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\ReviewRepository;
use App\Repository\SubjectRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private UserRepository $userRepository,
        private CourseRepository $courseRepository,
        private SubjectRepository $subjectRepository,
        private EnrollmentRepository $enrollmentRepository,
        private ReviewRepository $reviewRepository
    ) {
    }

    public function getGlobalStatistics(): array
    {
        return [
            'users' => [
                'total' => $this->userRepository->count([]),
                'teachers' => $this->userRepository->countTeachers(),
                'students' => $this->userRepository->countStudents(),
                'recent' => $this->userRepository->findRecentUsers(5),
            ],
            'courses' => [
                'total' => $this->courseRepository->countTotal(),
                'recent' => $this->courseRepository->findRecentCourses(5),
                'popular' => $this->courseRepository->findPopularCourses(5),
                'by_subject' => $this->subjectRepository->countCoursesBySubject(),
            ],
            'enrollments' => [
                'total' => $this->enrollmentRepository->countTotal(),
                'recent' => $this->enrollmentRepository->findRecentEnrollments(10),
                'stats' => $this->enrollmentRepository->getEnrollmentStats(),
            ],
            'reviews' => [
                'total' => $this->reviewRepository->countTotal(),
                'recent' => $this->reviewRepository->findRecentReviews(10),
                'average_rating' => $this->reviewRepository->getAverageRating(),
            ],
            'subjects' => [
                'total' => $this->subjectRepository->count([]),
            ],
        ];
    }

    public function getTeacherStatistics($teacher): array
    {
        $courses = $this->courseRepository->findByTeacher($teacher);
        
        $totalEnrollments = 0;
        $totalReviews = 0;
        $totalRating = 0;
        $coursesWithRating = 0;
        
        foreach ($courses as $course) {
            $totalEnrollments += $course->getEnrollmentCount();
            $totalReviews += $course->getReviews()->count();
            
            if ($course->getAverageRating()) {
                $totalRating += $course->getAverageRating();
                $coursesWithRating++;
            }
        }
        
        return [
            'total_courses' => count($courses),
            'total_enrollments' => $totalEnrollments,
            'total_reviews' => $totalReviews,
            'average_rating' => $coursesWithRating > 0 ? round($totalRating / $coursesWithRating, 1) : 0,
            'courses' => $courses,
        ];
    }

    public function getStudentStatistics($student): array
    {
        $enrollments = $this->enrollmentRepository->findBy(['student' => $student]);
        $reviews = $this->reviewRepository->findBy(['student' => $student]);
        
        return [
            'total_enrollments' => count($enrollments),
            'total_reviews' => count($reviews),
            'recent_enrollments' => $this->enrollmentRepository->findBy(
                ['student' => $student], 
                ['enrolledAt' => 'DESC'], 
                5
            ),
            'recent_reviews' => $this->reviewRepository->findBy(
                ['student' => $student], 
                ['createdAt' => 'DESC'], 
                5
            ),
        ];
    }

    public function getDashboardData(): array
    {
        return [
            'total_users' => $this->userRepository->count([]),
            'total_teachers' => $this->userRepository->countTeachers(),
            'total_students' => $this->userRepository->countStudents(),
            'total_courses' => $this->courseRepository->countTotal(),
            'total_subjects' => $this->subjectRepository->count([]),
            'total_enrollments' => $this->enrollmentRepository->countTotal(),
            'total_reviews' => $this->reviewRepository->countTotal(),
            'average_rating' => $this->reviewRepository->getAverageRating(),
            'popular_courses' => $this->courseRepository->findPopularCourses(6),
            'recent_courses' => $this->courseRepository->findRecentCourses(6),
            'recent_users' => $this->userRepository->findRecentUsers(5),
            'recent_enrollments' => $this->enrollmentRepository->findRecentEnrollments(5),
            'recent_reviews' => $this->reviewRepository->findRecentReviews(5),
            'courses_by_subject' => $this->subjectRepository->countCoursesBySubject(),
        ];
    }
}