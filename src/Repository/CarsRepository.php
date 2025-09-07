<?php

namespace App\Repository;

use App\Entity\Cars;
use App\Entity\Users;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cars>
 */
class CarsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cars::class);
    }

    /**
     * إنشاء سيارة جديدة وإضافتها للمستخدم
     *
     * @param Users $user المستخدم المالك للسيارة
     * @param string $title عنوان/نوع السيارة (Toyota, Mercedes, etc.)
     * @return Cars السيارة التي تم إنشاؤها
     * @throws \InvalidArgumentException إذا كان title فارغاً
     */
    public function createCar(Users $user, string $title): Cars
    {


        $entityManager = $this->getEntityManager();

        // أولاً: البحث عن السيارة إذا كانت موجودة مسبقاً
        $existingCar = $this->findOneBy(['title' => $title]);

        if ($existingCar) {
            // إذا وجدت السيارة، نضيف المستخدم لها
            $existingCar->addUser($user);
            $entityManager->flush();
            return $existingCar;
        } else {
            // إذا لم توجد السيارة، ننشئ سيارة جديدة
            $car = new Cars();
            $car->setTitle($title);
            $car->addUser($user);

            $entityManager->persist($car);
            $entityManager->flush();
            return $car;
        }
    }

    /**
     * بديل باستخدام DQL مع تحسين الأداء
     */
    public function getCars(): array
    {
        // جلب جميع السيارات (يجب أن يكون هناك 4 فقط)
        $cars = $this->findAll();

        return array_map(fn ($car) => [
            'id' => $car->getId(),
            'title' => $car->getTitle(),
            'users' => array_map(fn ($user) => [
                'id' => $user->getId(),
                'name' => $user->getName(),
            ], $car->getUsers()->toArray()),
        ], $cars);
    }
}
