<?php

namespace App\Repository;

use App\Entity\Recipe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recipe>
 */
class RecipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recipe::class);
    }

    public function save(Recipe $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Recipe $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return Recipe[] Returns an array of Recipe objects
     */
    public function findByGrindSize(string $grindSize): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.grindSize = :grindSize')
            ->setParameter('grindSize', $grindSize)
            ->orderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Recipe[] Returns an array of Recipe objects
     */
    public function findByRoastLevel(string $roastLevel): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.roastLevel = :roastLevel')
            ->setParameter('roastLevel', $roastLevel)
            ->orderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Recipe[] Returns an array of Recipe objects
     */
    public function findByBrewTimeRange(int $minTime, int $maxTime): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.brewTime >= :minTime')
            ->andWhere('r.brewTime <= :maxTime')
            ->setParameter('minTime', $minTime)
            ->setParameter('maxTime', $maxTime)
            ->orderBy('r.brewTime', 'ASC')
            ->getQuery()
            ->getResult();
    }
}