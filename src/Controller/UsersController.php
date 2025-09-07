<?php

namespace App\Controller;

use App\Repository\UsersRepository;
use App\Type\UserRole;
use App\Validator\CreateUserSchema;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

final class UsersController extends AbstractController
{
    private UsersRepository $usersRepository;

    public function __construct(UsersRepository $usersRepository)
    {
        $this->usersRepository = $usersRepository;
    }

    #[Route('/users', name: 'create_user', methods: ['POST'])]
    public function createUser(Request $request, ValidatorInterface $validator): JsonResponse
    {
        // 1️⃣ استرجاع البيانات من JSON
        $data = json_decode($request->getContent(), true);

        // التحقق من صحة JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json([
                'status' => 'fail',
                'message' => 'Invalid JSON format',
            ], 400);
        }

        // 2️⃣ إنشاء كائن التحقق وتعيين البيانات
        $createUserSchema = new CreateUserSchema();

        $createUserSchema->name = $data['name'] ?? null;

        if (isset($data['age'])) {
            $createUserSchema->age = is_numeric($data['age']) ? (int)$data['age'] : null;
        }

        $createUserSchema->role = $data['role'] ?? null;

        // 3️⃣ التحقق من الصحة
        $errors = $validator->validate($createUserSchema);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }

            return $this->json([
                'status' => 'fail',
                'message' => $errorMessages[0],
            ], 400);
        }

        // 4️⃣ إنشاء المستخدم
        try {
            $userRole = null;
            if ($createUserSchema->role !== null) {
                $userRole = UserRole::from($createUserSchema->role);
            }

            $user = $this->usersRepository->createUser([
                'name' => $createUserSchema->name,
                'age' => $createUserSchema->age,
                'role' => $userRole,
            ]);

            return $this->json([
                'status' => 'success',
                'message' => 'User created successfully',
                'data' => [
                    'user' => [
                        'id' => $user->getId(),
                        'name' => $user->getName(),
                        'age' => $user->getAge(),
                        'role' => $user->getRole()->value
                    ]
                ]
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Failed to create user: ' . $e->getMessage(),
            ], 500);
        }
    }

    // #[Route('/users', name: 'get_users', methods: ['GET'])]
    // public function getUsers(): JsonResponse
    // {
    //     try {
    //         // استدعاء الدالة من الـ Repository لاسترجاع جميع المستخدمين مع NIC
    //         $users = $this->usersRepository->getUsers();

    //         // تحضير البيانات للإرجاع
    //         $usersData = [];
    //         foreach ($users as $user) {
    //             $userData = [
    //                 'id' => $user->getId(),
    //                 'name' => $user->getName(),
    //                 'age' => $user->getAge(),
    //                 'role' => $user->getRole()->value
    //             ];

    //             // إضافة بيانات NIC إذا كانت موجودة
    //             if ($user->getNic() !== null) {
    //                 $userData['nic'] = [
    //                     'id' => $user->getNic()->getId(),
    //                     'number' => $user->getNic()->getNumber(),
    //                     // أضف أي حقول أخرى تحتاجها من NIC
    //                 ];
    //             } else {
    //                 $userData['nic'] = null;
    //             }

    //             $usersData[] = $userData;
    //         }

    //         return $this->json([
    //             'status' => 'success',
    //             'data' => [
    //                 'users' => $usersData
    //             ]
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return $this->json([
    //             'status' => 'error',
    //             'message' => 'Failed to retrieve users: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }


    #[Route('/users', name: 'get_users', methods: ['GET'])]
    public function getUsers(): JsonResponse
    {
        // نستعمل method الجديدة من repository
        $data = $this->usersRepository->getUsers();

        return new JsonResponse($data);
    }

    #[Route('/users-mth-two', name: 'get_users_mth_two', methods: ['GET'])]
    public function getUsersMthTwo(): JsonResponse
    {
        // نستعمل النسخة الجديدة اللي تعمل join
        $data = $this->usersRepository->getUsersMthTwo();

        return new JsonResponse($data);
    }
}
