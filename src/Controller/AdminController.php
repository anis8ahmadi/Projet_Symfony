<?php

namespace App\Controller;

use App\Form\ProfileType;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\ReviewRepository;
use App\Repository\SubjectRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(
        Request $request,
        UserRepository $userRepository,
        CourseRepository $courseRepository,
        SubjectRepository $subjectRepository,
        EnrollmentRepository $enrollmentRepository,
        ReviewRepository $reviewRepository,
        PaginatorInterface $paginator
    ): Response {
        // General statistics
        $stats = [
            'total_users' => $userRepository->count([]),
            'total_teachers' => $userRepository->countTeachers(),
            'total_students' => $userRepository->countStudents(),
            'total_courses' => $courseRepository->countTotal(),
            'total_subjects' => $subjectRepository->count([]),
            'total_enrollments' => $enrollmentRepository->countTotal(),
            'total_reviews' => $reviewRepository->countTotal(),
            'average_rating' => $reviewRepository->getAverageRating(),
        ];

        // Courses by subject
        $coursesBySubject = $subjectRepository->countCoursesBySubject();

        // Paginated users list
        $usersQuery = $userRepository->createQueryBuilder('u')
            ->orderBy('u.createdAt', 'DESC')
            ->getQuery();

        $users = $paginator->paginate(
            $usersQuery,
            $request->query->getInt('page', 1),
            10 // 10 users per page
        );

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'courses_by_subject' => $coursesBySubject,
            'users' => $users,
        ]);
    }

    #[Route('/users', name: 'app_admin_users')]
    public function users(UserRepository $userRepository): Response
    {
        $teachers = $userRepository->findTeachers();
        $students = $userRepository->findStudents();

        return $this->render('admin/users.html.twig', [
            'teachers' => $teachers,
            'students' => $students,
        ]);
    }

    #[Route('/courses', name: 'app_admin_courses')]
    public function courses(CourseRepository $courseRepository): Response
    {
        $courses = $courseRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/courses.html.twig', [
            'courses' => $courses,
        ]);
    }

    #[Route('/statistics', name: 'app_admin_statistics')]
    public function statistics(
        UserRepository $userRepository,
        CourseRepository $courseRepository,
        SubjectRepository $subjectRepository,
        EnrollmentRepository $enrollmentRepository,
        ReviewRepository $reviewRepository
    ): Response {
        $stats = [
            'users' => [
                'total' => $userRepository->count([]),
                'teachers' => $userRepository->countTeachers(),
                'students' => $userRepository->countStudents(),
            ],
            'courses' => [
                'total' => $courseRepository->countTotal(),
                'by_subject' => $subjectRepository->countCoursesBySubject(),
            ],
            'enrollments' => [
                'total' => $enrollmentRepository->countTotal(),
                'recent_stats' => $enrollmentRepository->getEnrollmentStats(),
            ],
            'reviews' => [
                'total' => $reviewRepository->countTotal(),
                'average_rating' => $reviewRepository->getAverageRating(),
            ],
        ];

        return $this->render('admin/statistics.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/profile', name: 'app_admin_profile')]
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
            return $this->redirectToRoute('app_admin_profile');
        }

        return $this->render('profile/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/user/{id}/details', name: 'app_admin_user_details')]
    public function userDetails(int $id, UserRepository $userRepository): Response
    {
        $user = $userRepository->find($id);
        
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }

        return $this->render('admin/user_details.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/user/{id}/edit', name: 'app_admin_user_edit')]
    public function editUser(
        int $id,
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = $userRepository->find($id);
        
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }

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

            $this->addFlash('success', 'Utilisateur modifié avec succès !');
            return $this->redirectToRoute('app_admin_dashboard');
        }

        return $this->render('admin/user_edit.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }

    #[Route('/user/{id}/delete', name: 'app_admin_user_delete', methods: ['POST'])]
    public function deleteUser(
        int $id,
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $userRepository->find($id);
        
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }

        // Vérifier le token CSRF
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
            // Ne pas supprimer l'admin actuel
            if ($user === $this->getUser()) {
                $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte !');
            } else {
                $entityManager->remove($user);
                $entityManager->flush();
                $this->addFlash('success', 'Utilisateur supprimé avec succès !');
            }
        } else {
            $this->addFlash('error', 'Token CSRF invalide !');
        }

        return $this->redirectToRoute('app_admin_dashboard');
    }

    #[Route('/api/stats', name: 'app_admin_api_stats')]
    public function getStats(
        UserRepository $userRepository,
        CourseRepository $courseRepository,
        SubjectRepository $subjectRepository,
        ReviewRepository $reviewRepository
    ): Response {
        $stats = [
            'total_users' => $userRepository->count([]),
            'total_teachers' => $userRepository->countTeachers(),
            'total_students' => $userRepository->countStudents(),
            'total_courses' => $courseRepository->countTotal(),
            'average_rating' => $reviewRepository->getAverageRating(),
        ];

        $coursesBySubject = $subjectRepository->countCoursesBySubject();

        return $this->json([
            'stats' => $stats,
            'courses_by_subject' => $coursesBySubject
        ]);
    }
}