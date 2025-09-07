<?php

namespace App\Repository;

use App\Entity\Users;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Type\UserRole;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Users>
 */
class UsersRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Users::class);
        $this->entityManager = $entityManager;
    }

    /**
     * Create and persist a new user
     *
     * @param array $data ['name' => string, 'age' => int, 'role' => UserRole|null]
     * @return Users
     */
    public function createUser(array $data): Users
    {
        $user = new Users();
        $user->setName($data['name']);
        $user->setAge($data['age']);

        // Set role if provided, else it remains the default UserRole::USER
        if (!empty($data['role']) && $data['role'] instanceof UserRole) {
            $user->setRole($data['role']);
        }

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    /**
    * Check if a user exists by ID
    *
    * @param int $id
    * @return bool
    */
    public function existUser(int $id): bool
    {
        $user = $this->find($id);
        return $user !== null;
    }

    /**
    * Get a user by ID
    *
    * @param int $userId
    * @return Users
    */
    public function getUserById(int $userId): Users
    {
        return $this->find($userId);
    }



    /**
     * ترجع جميع الـ users مع nic و posts في query واحدة
     */
    public function getUsers(): array
    {
        $qb = $this->createQueryBuilder('u')
            ->leftJoin('u.nic', 'n')
            ->addSelect('n')
            ->leftJoin('u.posts', 'p')
            ->addSelect('p')
            ->leftJoin('u.cars', 'c') // إضافة join للسيارات
            ->addSelect('c');

        $users = $qb->getQuery()->getResult();

        return array_map(fn ($user) => [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'age' => $user->getAge(),
            'role' => $user->getRole()->value, // استخدام value لأنها enum
            'nic' => $user->getNic() ? [
                'id' => $user->getNic()->getId(),
                'number' => $user->getNic()->getNumber(),
            ] : null,
            'posts' => array_map(fn ($post) => [
                'id' => $post->getId(),
                'title' => $post->getTitle(),
            ], $user->getPosts()->toArray()),
            'cars' => array_map(fn ($car) => [ // إضافة معلومات السيارات
                'id' => $car->getId(),
                'title' => $car->getTitle(),
            ], $user->getCars()->toArray()),
        ], $users);
    }

    /**
     * ترجع جميع الـ users مع nic و posts و cars على شكل array جاهز للـ JSON
     */
    public function getUsersMthTwo(): array
    {
        $users = $this->findAll();

        return array_map(fn ($user) => [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'age' => $user->getAge(),
            'role' => $user->getRole()->name,
            'nic' => $user->getNic() ? [
                'id' => $user->getNic()->getId(),
                'number' => $user->getNic()->getNumber(),
            ] : null,
            'posts' => array_map(fn ($post) => [
                'id' => $post->getId(),
                'title' => $post->getTitle(),
            ], $user->getPosts()->toArray()),
            'cars' => array_map(fn ($car) => [
                'id' => $car->getId(),
                'title' => $car->getTitle(),
            ], $user->getCars()->toArray()),
        ], $users);
    }




}
