<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;
use App\Type\UserRole;

class CreateUserSchema
{
    #[Assert\NotBlank(message: "Name is required.")]
    #[Assert\Length(
        max: 10,
        maxMessage: "Name cannot be longer than {{ limit }} characters."
    )]
    public ?string $name = null;

    #[Assert\NotBlank(message: "Age is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'Age must be an integer.'
    )]
    public ?int $age = null;

    #[Assert\Choice(
        choices: [UserRole::USER->value, UserRole::ADMIN->value, null],
        message: "Role must be 'user' or 'admin'."
    )]
    public ?string $role = null;
}
