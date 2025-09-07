<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;

class CreatePostSchema
{
    #[Assert\NotBlank(message: "User ID is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'User ID must be an integer.'
    )]
    public ?int $userId = null;

    #[Assert\NotBlank(message: "Title is required.")]
    #[Assert\Length(
        max: 20,
        maxMessage: "Title cannot be longer than {{ limit }} characters."
    )]
    public ?string $title = null;
}
