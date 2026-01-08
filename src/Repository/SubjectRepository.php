<?php

namespace App\Repository;

use App\Entity\Subject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Subject>
 */
class SubjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subject::class);
    }

    /**
     * @return Subject[] Returns an array of Subject objects with course count
     */
    public function findAllWithCourseCount(): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.courses', 'c')
            ->addSelect('COUNT(c.id) as courseCount')
            ->groupBy('s.id')
            ->orderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countCoursesBySubject(): array
    {
        return $this->createQueryBuilder('s')
            ->select('s.name, COUNT(c.id) as courseCount')
            ->leftJoin('s.courses', 'c')
            ->groupBy('s.id')
            ->orderBy('courseCount', 'DESC')
            ->getQuery()
            ->getResult();
    }
}