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

#[Route('/student')]
#[IsGranted('ROLE_STUDENT')]
class StudentController extends AbstractController
{
    #[Route('/dashboard', name: 'app_student_dashboard')]
    public function dashboard(
        CourseRepository $courseRepository,
        EnrollmentRepository $enrollmentRepository,
        ReviewRepository $reviewRepository
    ): Response {
        $user = $this->getUser();
        $enrolledCourses = $courseRepository->findEnrolledCourses($user);
        $recentEnrollments = $enrollmentRepository->findBy(['student' => $user], ['enrolledAt' => 'DESC'], 5);
        $userReviews = $reviewRepository->findBy(['student' => $user], ['createdAt' => 'DESC'], 5);

        return $this->render('student/dashboard.html.twig', [
            'enrolled_courses' => $enrolledCourses,
            'recent_enrollments' => $recentEnrollments,
            'user_reviews' => $userReviews,
            'stats' => [
                'total_enrollments' => count($enrolledCourses),
                'total_reviews' => count($userReviews),
            ]
        ]);
    }

    #[Route('/profile', name: 'app_student_profile')]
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
            return $this->redirectToRoute('app_student_profile');
        }

        return $this->render('profile/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}