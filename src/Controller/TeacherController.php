<?php

namespace App\Controller;

use App\Form\ProfileType;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teacher')]
#[IsGranted('ROLE_TEACHER')]
class TeacherController extends AbstractController
{
    #[Route('/dashboard', name: 'app_teacher_dashboard')]
    public function dashboard(
        CourseRepository $courseRepository,
        EnrollmentRepository $enrollmentRepository,
        ReviewRepository $reviewRepository
    ): Response {
        $user = $this->getUser();
        $courses = $courseRepository->findByTeacher($user);
        
        // Calculate statistics
        $totalCourses = count($courses);
        $totalEnrollments = 0;
        $totalReviews = 0;
        $averageRating = 0;
        
        foreach ($courses as $course) {
            $totalEnrollments += $course->getEnrollmentCount();
            $totalReviews += $course->getReviews()->count();
            if ($course->getAverageRating()) {
                $averageRating += $course->getAverageRating();
            }
        }
        
        $averageRating = $totalCourses > 0 ? round($averageRating / $totalCourses, 1) : 0;

        return $this->render('teacher/dashboard.html.twig', [
            'courses' => $courses,
            'stats' => [
                'total_courses' => $totalCourses,
                'total_enrollments' => $totalEnrollments,
                'total_reviews' => $totalReviews,
                'average_rating' => $averageRating,
            ]
        ]);
    }

    #[Route('/profile', name: 'app_teacher_profile')]
    public function profile(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = $this->getUser();
        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle password change if provided
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($hashedPassword);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Votre profil a été mis à jour avec succès !');
            return $this->redirectToRoute('app_teacher_profile');
        }

        return $this->render('profile/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}