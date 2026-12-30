<?php

namespace App\Repository;

use App\Entity\Pasajero;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pasajero>
 *
 * @method Pasajero|null find($id, $lockMode = null, $lockVersion = null)
 * @method Pasajero|null findOneBy(array $criteria, array $orderBy = null)
 * @method Pasajero[]    findAll()
 * @method Pasajero[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PasajeroRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pasajero::class);
    }
}
