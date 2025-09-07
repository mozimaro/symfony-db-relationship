<?php

namespace App\Repository;

use App\Entity\Nics;
use App\Entity\Users;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Nics>
 */
class NicsRepository extends ServiceEntityRepository
{
    private UsersRepository $usersRepository;

    public function __construct(
        ManagerRegistry $registry,
        UsersRepository $usersRepository
    ) {
        parent::__construct($registry, Nics::class);
        $this->usersRepository = $usersRepository;
    }

    /**
     * Create and persist a new NIC
     *
     * @param array $data ['user' => Users, 'number' => int]
     * @return Nics
     */
public function createNic(Users $user, int $number): Nics
{
    $entityManager = $this->getEntityManager();

    // إنشاء بطاقة الهوية الجديدة وربطها بالمستخدم
    $nic = new Nics();
    $nic->setNumber($number);
    $nic->setUser($user);

    $entityManager->persist($nic);
    $entityManager->flush();

    return $nic;
}


    /**
       * Check if a NIC exists by user ID
       *
       * @param int $userId
       * @return bool
       */
    public function existNic(int $userId): bool
    {
        $nic = $this->findOneBy(['user' => $userId]);
        return $nic !== null;
    }
}
