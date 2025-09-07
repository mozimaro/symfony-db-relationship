<?php

namespace App\Controller;

use App\Validator\CreateNicSchema;
use App\Repository\UsersRepository;
use App\Repository\NicsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class NicsController extends AbstractController
{
    private UsersRepository $usersRepository;
    private NicsRepository $nicsRepository;
    private ValidatorInterface $validator;

    public function __construct(
        UsersRepository $usersRepository,
        NicsRepository $nicsRepository,
        ValidatorInterface $validator
    ) {
        $this->usersRepository = $usersRepository;
        $this->nicsRepository = $nicsRepository;
        $this->validator = $validator;
    }

    #[Route('/nics/{userId}', name: 'create_nic', methods: ['POST'])]
    #[Route('/nics/{userId}', name: 'create_nic', methods: ['POST'])]
    public function createNic(int $userId, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json([
                'status' => 'fail',
                'message' => 'Invalid JSON format',
            ], 400);
        }

        $number = $data['number'] ?? null;
        if (is_string($number) && is_numeric($number)) {
            $number = (int)$number;
        }

        $createNicSchema = new CreateNicSchema();
        $createNicSchema->userId = $userId;
        $createNicSchema->number = $number;

        $errors = $this->validator->validate($createNicSchema);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }

            return $this->json([
                'status' => 'fail',
                'message' => $errorMessages[0],
                'errors' => $errorMessages
            ], 400);
        }

        // جلب المستخدم مرة واحدة
        $user = $this->usersRepository->find($createNicSchema->userId);
        if (!$user) {
            return $this->json([
                'status' => 'fail',
                'message' => 'User not found',
            ], 404);
        }

        // التحقق إذا كان لديه NIC بالفعل
        if ($this->nicsRepository->existNic($user->getId())) {
            return $this->json([
                'status' => 'fail',
                'message' => 'User already have NIC',
            ], 400);
        }

        try {
            $nic = $this->nicsRepository->createNic($user, $createNicSchema->number);

            return $this->json([
                'status' => 'success',
                'message' => 'Create NIC of user success',
            ], 201);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Failed to create NIC: ' . $e->getMessage(),
            ], 500);
        }
    }

}
