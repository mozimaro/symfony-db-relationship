<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;

class CreateNicSchema
{
    // userId سيكون من Path parameter، لذلك لا نحتاج constraints له هنا
    // لكن يمكننا الاحتفاظ به إذا أردنا التحقق من صحته
    #[Assert\NotBlank(message: "User ID is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'User ID must be an integer.'
    )]
    #[Assert\Positive(message: 'User ID must be a positive integer.')]
    public ?int $userId = null;

    #[Assert\NotBlank(message: "NIC number is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'NIC number must be a integer.'
    )]
    #[Assert\Length(
        min: 1,
        max: 8,
        minMessage: 'NIC number cannot be empty.',
        maxMessage: 'NIC number cannot be longer than {{ limit }} characters.'
    )]
    public ?int $number = null;
}
