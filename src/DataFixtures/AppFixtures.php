<?php

namespace App\DataFixtures;

use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Review;
use App\Entity\Subject;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create subjects
        $subjects = [
            'Mathématiques' => 'Sciences exactes et calculs',
            'Informatique' => 'Programmation et technologies',
            'Physique' => 'Sciences physiques et expérimentales',
            'Chimie' => 'Sciences chimiques et moléculaires',
            'Français' => 'Langue et littérature française',
            'Anglais' => 'Langue anglaise',
            'Histoire' => 'Histoire et civilisations',
            'Géographie' => 'Géographie et territoires',
            'Philosophie' => 'Réflexion et pensée critique',
            'Économie' => 'Sciences économiques et sociales'
        ];

        $subjectEntities = [];
        foreach ($subjects as $name => $description) {
            $subject = new Subject();
            $subject->setName($name);
            $subject->setDescription($description);
            $manager->persist($subject);
            $subjectEntities[] = $subject;
        }

        // Create admin user
        $admin = new User();
        $admin->setEmail('admin@elearning.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('System');
        $admin->setRoles([User::ROLE_ADMIN]);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setIsVerified(true);
        $manager->persist($admin);

        // Create teachers
        $teachers = [
            ['Marie', 'Dupont', 'marie.dupont@elearning.com', 'Mathématiques et Physique'],
            ['Jean', 'Martin', 'jean.martin@elearning.com', 'Informatique et Technologies'],
            ['Sophie', 'Bernard', 'sophie.bernard@elearning.com', 'Langues et Littérature'],
            ['Pierre', 'Durand', 'pierre.durand@elearning.com', 'Sciences Humaines'],
            ['Claire', 'Moreau', 'claire.moreau@elearning.com', 'Sciences Expérimentales']
        ];

        $teacherEntities = [];
        foreach ($teachers as $teacherData) {
            $teacher = new User();
            $teacher->setEmail($teacherData[2]);
            $teacher->setFirstName($teacherData[0]);
            $teacher->setLastName($teacherData[1]);
            $teacher->setSpecialty($teacherData[3]);
            $teacher->setRoles([User::ROLE_TEACHER]);
            $teacher->setPassword($this->passwordHasher->hashPassword($teacher, 'teacher123'));
            $teacher->setIsVerified(true);
            $manager->persist($teacher);
            $teacherEntities[] = $teacher;
        }

        // Create students
        $students = [
            ['Alice', 'Johnson', 'alice.johnson@elearning.com', 'Université'],
            ['Bob', 'Smith', 'bob.smith@elearning.com', 'Master'],
            ['Emma', 'Wilson', 'emma.wilson@elearning.com', 'Lycée'],
            ['Lucas', 'Brown', 'lucas.brown@elearning.com', 'Université'],
            ['Léa', 'Davis', 'lea.davis@elearning.com', 'Master'],
            ['Thomas', 'Miller', 'thomas.miller@elearning.com', 'Doctorat'],
            ['Chloé', 'Garcia', 'chloe.garcia@elearning.com', 'Université'],
            ['Hugo', 'Rodriguez', 'hugo.rodriguez@elearning.com', 'Lycée'],
            ['Manon', 'Martinez', 'manon.martinez@elearning.com', 'Master'],
            ['Antoine', 'Anderson', 'antoine.anderson@elearning.com', 'Université']
        ];

        $studentEntities = [];
        foreach ($students as $studentData) {
            $student = new User();
            $student->setEmail($studentData[2]);
            $student->setFirstName($studentData[0]);
            $student->setLastName($studentData[1]);
            $student->setSchoolLevel($studentData[3]);
            $student->setRoles([User::ROLE_STUDENT]);
            $student->setPassword($this->passwordHasher->hashPassword($student, 'student123'));
            $student->setIsVerified(true);
            $manager->persist($student);
            $studentEntities[] = $student;
        }

        $manager->flush();

        // Create courses
        $courses = [
            [
                'title' => 'Algèbre Linéaire Avancée',
                'description' => 'Cours complet sur l\'algèbre linéaire avec applications pratiques. Étude des espaces vectoriels, matrices, déterminants et systèmes linéaires.',
                'subject' => $subjectEntities[0], // Mathématiques
                'teacher' => $teacherEntities[0],
                'level' => 'Université'
            ],
            [
                'title' => 'Programmation Web avec Symfony',
                'description' => 'Apprenez à développer des applications web modernes avec le framework Symfony. De la configuration à la mise en production.',
                'subject' => $subjectEntities[1], // Informatique
                'teacher' => $teacherEntities[1],
                'level' => 'Master'
            ],
            [
                'title' => 'Mécanique Quantique Introduction',
                'description' => 'Introduction aux concepts fondamentaux de la mécanique quantique. Équation de Schrödinger, principe d\'incertitude et applications.',
                'subject' => $subjectEntities[2], // Physique
                'teacher' => $teacherEntities[0],
                'level' => 'Master'
            ],
            [
                'title' => 'Chimie Organique Fondamentale',
                'description' => 'Étude des composés organiques, réactions et mécanismes. Nomenclature, stéréochimie et synthèse organique.',
                'subject' => $subjectEntities[3], // Chimie
                'teacher' => $teacherEntities[4],
                'level' => 'Université'
            ],
            [
                'title' => 'Littérature Française du XIXe siècle',
                'description' => 'Analyse des grands auteurs et mouvements littéraires du XIXe siècle français. Romantisme, réalisme et naturalisme.',
                'subject' => $subjectEntities[4], // Français
                'teacher' => $teacherEntities[2],
                'level' => 'Lycée'
            ],
            [
                'title' => 'English Grammar and Composition',
                'description' => 'Comprehensive course on English grammar rules and composition techniques. Perfect for intermediate to advanced learners.',
                'subject' => $subjectEntities[5], // Anglais
                'teacher' => $teacherEntities[2],
                'level' => 'Université'
            ],
            [
                'title' => 'Histoire de la Révolution Française',
                'description' => 'Étude approfondie de la Révolution française, ses causes, son déroulement et ses conséquences sur l\'Europe.',
                'subject' => $subjectEntities[6], // Histoire
                'teacher' => $teacherEntities[3],
                'level' => 'Lycée'
            ],
            [
                'title' => 'Géographie Urbaine Contemporaine',
                'description' => 'Analyse des phénomènes urbains contemporains. Métropolisation, étalement urbain et développement durable.',
                'subject' => $subjectEntities[7], // Géographie
                'teacher' => $teacherEntities[3],
                'level' => 'Master'
            ],
            [
                'title' => 'Introduction à la Philosophie Morale',
                'description' => 'Exploration des grandes questions éthiques et morales. Étude des philosophes classiques et contemporains.',
                'subject' => $subjectEntities[8], // Philosophie
                'teacher' => $teacherEntities[3],
                'level' => 'Université'
            ],
            [
                'title' => 'Microéconomie et Marchés',
                'description' => 'Analyse du comportement des agents économiques et du fonctionnement des marchés. Offre, demande et équilibre.',
                'subject' => $subjectEntities[9], // Économie
                'teacher' => $teacherEntities[4],
                'level' => 'Université'
            ]
        ];

        $courseEntities = [];
        foreach ($courses as $courseData) {
            $course = new Course();
            $course->setTitle($courseData['title']);
            $course->setDescription($courseData['description']);
            $course->setSubject($courseData['subject']);
            $course->setTeacher($courseData['teacher']);
            $course->setSchoolLevel($courseData['level']);
            
            // Set random creation date in the last 3 months
            $randomDate = new \DateTimeImmutable('-' . rand(1, 90) . ' days');
            $course->setCreatedAt($randomDate);
            $course->setUpdatedAt($randomDate);
            
            $manager->persist($course);
            $courseEntities[] = $course;
        }

        $manager->flush();

        // Create enrollments
        foreach ($courseEntities as $course) {
            // Random number of enrollments per course (1-8)
            $enrollmentCount = rand(1, 8);
            $enrolledStudents = array_rand($studentEntities, min($enrollmentCount, count($studentEntities)));
            
            if (!is_array($enrolledStudents)) {
                $enrolledStudents = [$enrolledStudents];
            }
            
            foreach ($enrolledStudents as $studentIndex) {
                $enrollment = new Enrollment();
                $enrollment->setCourse($course);
                $enrollment->setStudent($studentEntities[$studentIndex]);
                
                // Random enrollment date after course creation
                $enrollmentDate = $course->getCreatedAt()->modify('+' . rand(1, 30) . ' days');
                $enrollment->setEnrolledAt($enrollmentDate);
                
                $manager->persist($enrollment);
                
                // Update course enrollment count
                $course->setEnrollmentCount($course->getEnrollmentCount() + 1);
            }
        }

        $manager->flush();

        // Create reviews
        foreach ($courseEntities as $course) {
            $enrollments = $course->getEnrollments();
            
            // 60% chance that an enrolled student leaves a review
            foreach ($enrollments as $enrollment) {
                if (rand(1, 100) <= 60) {
                    $review = new Review();
                    $review->setCourse($course);
                    $review->setStudent($enrollment->getStudent());
                    $review->setRating(rand(3, 5)); // Mostly positive reviews
                    
                    $comments = [
                        'Excellent cours, très bien expliqué !',
                        'Contenu de qualité, je recommande vivement.',
                        'Très instructif, merci au professeur.',
                        'Cours intéressant mais parfois difficile à suivre.',
                        'Bonne approche pédagogique.',
                        'Ressources utiles et exercices pratiques.',
                        'Explications claires et exemples concrets.',
                        'Cours complet et bien structuré.'
                    ];
                    
                    if (rand(1, 100) <= 70) { // 70% chance of having a comment
                        $review->setComment($comments[array_rand($comments)]);
                    }
                    
                    // Review date after enrollment
                    $reviewDate = $enrollment->getEnrolledAt()->modify('+' . rand(1, 20) . ' days');
                    $review->setCreatedAt($reviewDate);
                    
                    $manager->persist($review);
                }
            }
            
            // Update course average rating
            $course->updateAverageRating();
            $manager->persist($course);
        }

        $manager->flush();
    }
}