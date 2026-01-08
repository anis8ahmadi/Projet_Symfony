<?php

namespace App\Repository;

use App\Entity\Enrollment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Enrollment>
 */
class EnrollmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Enrollment::class);
    }

    /**
     * @return Enrollment[] Returns recent enrollments
     */
    public function findRecentEnrollments(int $limit = 10): array
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.student', 's')
            ->leftJoin('e.course', 'c')
            ->addSelect('s', 'c')
            ->orderBy('e.enrolledAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countTotal(): int
    {
        return $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getEnrollmentStats(): array
    {
        return $this->createQueryBuilder('e')
            ->select('DATE(e.enrolledAt) as date, COUNT(e.id) as count')
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->setMaxResults(30)
            ->getQuery()
            ->getResult();
    }
}