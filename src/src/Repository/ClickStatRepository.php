<?php

namespace App\Repository;

use App\Entity\ClickStat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClickStat>
 */
class ClickStatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClickStat::class);
    }

    public function findByLink(int $linkId): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.link = :linkId')
            ->setParameter('linkId', $linkId)
            ->orderBy('c.clickedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getClicksByDate(int $linkId, int $days = 7): array
    {
        $startDate = new \DateTimeImmutable("-{$days} days");

        $conn = $this->getEntityManager()->getConnection();
        $sql = 'SELECT DATE(clicked_at) as date, COUNT(id) as clicks 
                FROM click_stats 
                WHERE link_id = :linkId AND clicked_at >= :startDate 
                GROUP BY DATE(clicked_at) 
                ORDER BY date ASC';

        return $conn->fetchAllAssociative($sql, [
            'linkId' => $linkId,
            'startDate' => $startDate->format('Y-m-d H:i:s'),
        ]);
    }

    public function countTotalClicks(): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
