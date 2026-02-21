<?php

namespace App\Repository;

use App\Entity\RozmieszczenieStrazakow;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RozmieszczenieStrazakowRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RozmieszczenieStrazakow::class);
    }
}
