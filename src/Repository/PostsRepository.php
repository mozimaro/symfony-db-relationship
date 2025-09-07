<?php

namespace App\Repository;

use App\Entity\Posts;
use App\Entity\Users;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Posts>
 */
class PostsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Posts::class);
    }

    /**
     */
  public function createPost(Users $user, string $title): Posts
{
    $entityManager = $this->getEntityManager();

    $post = new Posts();
    $post->setTitle($title);
    $post->setUser($user);

    $entityManager->persist($post);
    $entityManager->flush();

    return $post;
}
}
