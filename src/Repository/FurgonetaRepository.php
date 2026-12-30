<?php

namespace App\Repository;

use App\Entity\Furgoneta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Furgoneta>
 *
 * @method Furgoneta|null find($id, $lockMode = null, $lockVersion = null)
 * @method Furgoneta|null findOneBy(array $criteria, array $orderBy = null)
 * @method Furgoneta[]    findAll()
 * @method Furgoneta[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FurgonetaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Furgoneta::class);
    }

    public function buscarFurgonetasSinAsignar()
    {
        return $this->createQueryBuilder('f')
            ->leftJoin('f.trabajador', 't')
            ->andWhere('t.id IS NULL')
            ->getQuery()
            ->getResult();
    }
}
