<?php

namespace App\Repository;

use App\Entity\Link;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Link>
 */
class LinkRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Link::class);
    }

    public function findOneByShortCode(string $shortCode): ?Link
    {
        return $this->createQueryBuilder('l')
            ->where('l.shortCode = :shortCode')
            ->setParameter('shortCode', $shortCode)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findAllWithStats(): array
    {
        return $this->createQueryBuilder('l')
            ->orderBy('l.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countTotalLinks(): int
    {
        return (int) $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countTotalClicks(): int
    {
        return (int) $this->createQueryBuilder('l')
            ->select('SUM(l.clicks)')
            ->getQuery()
            ->getSingleScalarResult() ?: 0;
    }
}
