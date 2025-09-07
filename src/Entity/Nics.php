<?php

namespace App\Entity;

use App\Repository\NicsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NicsRepository::class)]
class Nics
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 8, nullable: false)]
    private int $number;

    #[ORM\OneToOne(inversedBy: 'nic')] // تغيير من 'nics' إلى 'nic'
    #[ORM\JoinColumn(name: "userId", referencedColumnName: "id", nullable: false, onDelete: 'CASCADE')]
    private Users $user;

    public function getId(): int
    {
        return $this->id;
    }

    public function getNumber(): int
    {
        return $this->number;
    }

    public function setNumber(int $number): static
    {
        $this->number = $number;
        return $this;
    }

    public function getUser(): Users
    {
        return $this->user;
    }

    public function setUser(Users $user): static
    {
        $this->user = $user;

        // important: synchronize inverse side
        if ($user->getNic() !== $this) { // تغيير من getNics إلى getNic
            $user->setNic($this); // تغيير من setNics إلى setNic
        }

        return $this;
    }
}
