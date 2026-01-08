<?php

namespace App\Repository;

use App\Entity\Course;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Course>
 */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    /**
     * @return Course[] Returns an array of Course objects
     */
    public function findBySearchCriteria(?string $search = null, ?string $subject = null, ?string $level = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.subject', 's')
            ->leftJoin('c.teacher', 't')
            ->addSelect('s', 't');

        if ($search) {
            $qb->andWhere('c.title LIKE :search OR c.description LIKE :search OR t.firstName LIKE :search OR t.lastName LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        if ($subject) {
            $qb->andWhere('s.name = :subject')
               ->setParameter('subject', $subject);
        }

        if ($level) {
            $qb->andWhere('c.schoolLevel = :level')
               ->setParameter('level', $level);
        }

        return $qb->orderBy('c.createdAt', 'DESC')
                  ->getQuery()
                  ->getResult();
    }

    /**
     * @return Course[] Returns popular courses
     */
    public function findPopularCourses(int $limit = 6): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.subject', 's')
            ->leftJoin('c.teacher', 't')
            ->addSelect('s', 't')
            ->orderBy('c.enrollmentCount', 'DESC')
            ->addOrderBy('c.averageRating', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Course[] Returns recent courses
     */
    public function findRecentCourses(int $limit = 6): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.subject', 's')
            ->leftJoin('c.teacher', 't')
            ->addSelect('s', 't')
            ->orderBy('c.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Course[] Returns courses by teacher
     */
    public function findByTeacher(User $teacher): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.subject', 's')
            ->addSelect('s')
            ->andWhere('c.teacher = :teacher')
            ->setParameter('teacher', $teacher)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Course[] Returns enrolled courses for a student
     */
    public function findEnrolledCourses(User $student): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.enrollments', 'e')
            ->leftJoin('c.subject', 's')
            ->leftJoin('c.teacher', 't')
            ->addSelect('s', 't')
            ->andWhere('e.student = :student')
            ->setParameter('student', $student)
            ->orderBy('e.enrolledAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function isStudentEnrolled(Course $course, User $student): bool
    {
        $result = $this->createQueryBuilder('c')
            ->leftJoin('c.enrollments', 'e')
            ->andWhere('c = :course')
            ->andWhere('e.student = :student')
            ->setParameter('course', $course)
            ->setParameter('student', $student)
            ->getQuery()
            ->getOneOrNullResult();

        return $result !== null;
    }

    public function countTotal(): int
    {
        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getSchoolLevels(): array
    {
        return $this->createQueryBuilder('c')
            ->select('DISTINCT c.schoolLevel')
            ->orderBy('c.schoolLevel', 'ASC')
            ->getQuery()
            ->getSingleColumnResult();
    }
}