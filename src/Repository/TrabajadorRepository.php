<?php

namespace App\Repository;

use App\Entity\Trabajador;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Trabajador>
 *
 * @method Trabajador|null find($id, $lockMode = null, $lockVersion = null)
 * @method Trabajador|null findOneBy(array $criteria, array $orderBy = null)
 * @method Trabajador[]    findAll()
 * @method Trabajador[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TrabajadorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Trabajador::class);
    }

    public function buscarTrabajadoresConFurgonetasYPasajeros()
    {
        return $this->createQueryBuilder('t')
            ->leftJoin('t.furgoneta', 'f')
            ->addSelect('f')
            ->leftJoin('f.pasajeros_m', 'pm')
            ->addSelect('pm')
            ->leftJoin('f.pasajeros_t', 'pt')
            ->addSelect('pt')
            ->orderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
