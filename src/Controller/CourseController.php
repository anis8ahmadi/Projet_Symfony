<?php

namespace App\Controller;

use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Review;
use App\Form\CourseType;
use App\Form\ReviewType;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/course')]
class CourseController extends AbstractController
{
    #[Route('/{id}', name: 'app_course_show', requirements: ['id' => '\d+'])]
    public function show(
        Course $course,
        CourseRepository $courseRepository,
        ReviewRepository $reviewRepository,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();
        $isEnrolled = false;
        $userReview = null;

        if ($user && $user->isStudent()) {
            $isEnrolled = $courseRepository->isStudentEnrolled($course, $user);
            $userReview = $reviewRepository->findOneBy(['course' => $course, 'student' => $user]);
        }

        // Handle review form
        $reviewForm = null;
        if ($isEnrolled && !$userReview) {
            $review = new Review();
            $reviewForm = $this->createForm(ReviewType::class, $review);
            $reviewForm->handleRequest($request);

            if ($reviewForm->isSubmitted() && $reviewForm->isValid()) {
                $review->setCourse($course);
                $review->setStudent($user);

                $entityManager->persist($review);
                
                // Update course average rating
                $course->updateAverageRating();
                $entityManager->persist($course);
                
                $entityManager->flush();

                $this->addFlash('success', 'Votre évaluation a été ajoutée avec succès !');
                return $this->redirectToRoute('app_course_show', ['id' => $course->getId()]);
            }
        }

        $reviews = $reviewRepository->findBy(['course' => $course], ['createdAt' => 'DESC']);

        return $this->render('course/show.html.twig', [
            'course' => $course,
            'is_enrolled' => $isEnrolled,
            'user_review' => $userReview,
            'reviews' => $reviews,
            'review_form' => $reviewForm?->createView(),
        ]);
    }

    #[Route('/create', name: 'app_course_create')]
    #[IsGranted('ROLE_TEACHER')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $course = new Course();
        $course->setTeacher($this->getUser());

        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($course);
            $entityManager->flush();

            $this->addFlash('success', 'Le cours a été créé avec succès !');
            return $this->redirectToRoute('app_teacher_dashboard');
        }

        return $this->render('course/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_course_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_TEACHER')]
    public function edit(Course $course, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Check if the current user is the teacher of this course
        if ($course->getTeacher() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier que vos propres cours.');
        }

        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $course->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            $this->addFlash('success', 'Le cours a été modifié avec succès !');
            return $this->redirectToRoute('app_course_show', ['id' => $course->getId()]);
        }

        return $this->render('course/edit.html.twig', [
            'course' => $course,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/enroll', name: 'app_course_enroll', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_STUDENT')]
    public function enroll(
        Course $course,
        CourseRepository $courseRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();

        // Check if already enrolled
        if ($courseRepository->isStudentEnrolled($course, $user)) {
            $this->addFlash('warning', 'Vous êtes déjà inscrit à ce cours.');
            return $this->redirectToRoute('app_course_show', ['id' => $course->getId()]);
        }

        $enrollment = new Enrollment();
        $enrollment->setCourse($course);
        $enrollment->setStudent($user);

        // Update enrollment count
        $course->setEnrollmentCount($course->getEnrollmentCount() + 1);

        $entityManager->persist($enrollment);
        $entityManager->persist($course);
        $entityManager->flush();

        $this->addFlash('success', 'Vous êtes maintenant inscrit au cours "' . $course->getTitle() . '" !');
        return $this->redirectToRoute('app_course_show', ['id' => $course->getId()]);
    }

    #[Route('/{id}/unenroll', name: 'app_course_unenroll', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_STUDENT')]
    public function unenroll(
        Course $course,
        EnrollmentRepository $enrollmentRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();

        $enrollment = $enrollmentRepository->findOneBy(['course' => $course, 'student' => $user]);
        
        if (!$enrollment) {
            $this->addFlash('error', 'Vous n\'êtes pas inscrit à ce cours.');
            return $this->redirectToRoute('app_course_show', ['id' => $course->getId()]);
        }

        // Update enrollment count
        $course->setEnrollmentCount(max(0, $course->getEnrollmentCount() - 1));

        $entityManager->remove($enrollment);
        $entityManager->persist($course);
        $entityManager->flush();

        $this->addFlash('success', 'Vous avez été désinscrit du cours "' . $course->getTitle() . '".');
        return $this->redirectToRoute('app_student_dashboard');
    }

    #[Route('/{id}/delete', name: 'app_course_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_TEACHER')]
    public function delete(Course $course, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Check if the current user is the teacher of this course
        if ($course->getTeacher() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez supprimer que vos propres cours.');
        }

        if ($this->isCsrfTokenValid('delete'.$course->getId(), $request->request->get('_token'))) {
            $entityManager->remove($course);
            $entityManager->flush();

            $this->addFlash('success', 'Le cours a été supprimé avec succès.');
        }

        return $this->redirectToRoute('app_teacher_dashboard');
    }
}