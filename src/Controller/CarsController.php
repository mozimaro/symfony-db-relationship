<?php

namespace App\Controller;

use App\Validator\CreateCarSchema;
use App\Repository\UsersRepository;
use App\Repository\CarsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CarsController extends AbstractController
{
    #[Route('/cars/{userId}', name: 'create_car', methods: ['POST'])]
    public function createCar(
        int $userId,
        Request $request,
        UsersRepository $usersRepository,
        CarsRepository $carsRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        // الحصول على البيانات من body
        $data = json_decode($request->getContent(), true);

        // إنشاء كائن Schema وتعيين القيم
        $createCarSchema = new CreateCarSchema();
        $createCarSchema->userId = $userId;
        $createCarSchema->title = $data['title'] ?? null;

        // التحقق من صحة البيانات
        $errors = $validator->validate($createCarSchema);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }

            return $this->json([
                'status' => 'fail',
                'message' => 'Validation failed',
                'errors' => $errorMessages
            ], 400);
        }

        // جلب المستخدم مرة واحدة
        $user = $usersRepository->find($userId);

        if (!$user) {
            return $this->json([
                'status' => 'fail',
                'message' => 'User not found'
            ], 404);
        }

        try {
            // إنشاء السيارة
            $car = $carsRepository->createCar($user, $createCarSchema->title);

            return $this->json([
                'status' => 'success',
                'message' => 'Car created successfully',
                'data' => [
                    'car' => [
                        'id' => $car->getId(),
                        'title' => $car->getTitle(),
                        'userId' => $car->getUsers()->first()->getId() // أول مستخدم (في حالة ManyToMany)
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'fail',
                'message' => 'An error occurred while creating the car'
            ], 500);
        }
    }


    #[Route('/cars', name: 'get_all_cars', methods: ['GET'])]
    public function getCars(CarsRepository $carsRepository): JsonResponse
    {
        try {
            // استدعاء الدالة من الـ repository
            $cars = $carsRepository->getCars();

            return $this->json([
                'status' => 'success',
                'message' => 'Get all cars success',
                'data' => [
                    'cars' => $cars
                ]
            ], 200);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'fail',
                'message' => 'An error occurred while fetching cars'
            ], 500);
        }
    }
}
