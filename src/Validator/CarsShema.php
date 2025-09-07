<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;

class CreateCarSchema
{
    #[Assert\NotBlank(message: "User ID is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'User ID must be an integer.'
    )]
    public ?int $userId = null;

    #[Assert\NotBlank(message: "Title is required.")]
    #[Assert\Choice(
        choices: ["Toyota", "Mercedes", "BMW", "Audi"],
        message: "Title must be one of: Toyota, Mercedes, BMW, Audi."
    )]
    public ?string $title = null;
}
