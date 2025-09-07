<?php

namespace App\Controller;

use App\Validator\CreatePostSchema;
use App\Repository\UsersRepository;
use App\Repository\PostsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class PostsController extends AbstractController
{
    #[Route('/posts/{userId}', name: 'create_post', methods: ['POST'])]
    public function createPost(
        int $userId,
        Request $request,
        UsersRepository $usersRepository,
        PostsRepository $postsRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        // الحصول على البيانات من body
        $data = json_decode($request->getContent(), true);

        // إنشاء كائن Schema وتعيين القيم
        $createPostSchema = new CreatePostSchema();
        $createPostSchema->userId = $userId;
        $createPostSchema->title = $data['title'] ?? null;

        // التحقق من صحة البيانات
        $errors = $validator->validate($createPostSchema);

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
            // إنشاء المنشور
            $post = $postsRepository->createPost($user, $createPostSchema->title);

            return $this->json([
                'status' => 'success',
                'message' => 'Post created successfully',
                'data' => [
                    'post' => [
                        'id' => $post->getId(),
                        'title' => $post->getTitle(),
                        'userId' => $post->getUser()->getId()
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'fail',
                'message' => 'An error occurred while creating the post'
            ], 500);
        }
    }
}
