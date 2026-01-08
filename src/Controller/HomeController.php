<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use App\Repository\SubjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(SubjectRepository $subjectRepository): Response
    {
        $subjects = $subjectRepository->findAll();

        return $this->render('home/index.html.twig', [
            'subjects' => $subjects,
        ]);
    }

    #[Route('/courses', name: 'app_courses')]
    public function courses(
        Request $request,
        CourseRepository $courseRepository,
        SubjectRepository $subjectRepository
    ): Response {
        $search = $request->query->get('search');
        $subject = $request->query->get('subject');
        $level = $request->query->get('level');

        $courses = $courseRepository->findBySearchCriteria($search, $subject, $level);
        $subjects = $subjectRepository->findAll();
        $levels = $courseRepository->getSchoolLevels();

        return $this->render('home/courses.html.twig', [
            'courses' => $courses,
            'subjects' => $subjects,
            'levels' => $levels,
            'current_search' => $search,
            'current_subject' => $subject,
            'current_level' => $level,
        ]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('home/about.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('home/contact.html.twig');
    }
}