<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Type\UserRole;

#[ORM\Entity(repositoryClass: UsersRepository::class)]
class Users
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 100, nullable: false)]
    private string $name;

    #[ORM\Column(nullable: false)]
    private int $age;

    #[ORM\Column(length: 10, enumType: UserRole::class)]
    private UserRole $role = UserRole::USER;

    #[ORM\OneToOne(mappedBy: 'user', cascade: ['persist', 'remove'], fetch: 'EAGER')]
    private ?Nics $nic = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Posts::class, cascade: ['persist', 'remove'], fetch: 'LAZY')]
    private Collection $posts;


    #[ORM\ManyToMany(targetEntity: Cars::class, inversedBy: 'users', fetch: 'LAZY')]
    #[ORM\JoinTable(name: 'users_cars')]
    private Collection $cars;
    public function __construct()
    {
        $this->posts = new ArrayCollection();
        $this->cars = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;
        return $this;
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function setRole(UserRole $role): static
    {
        $this->role = $role;
        return $this;
    }

    public function getNic(): ?Nics
    {
        return $this->nic;
    }

    public function setNic(Nics $nic): static
    {
        $this->nic = $nic;

        // important: synchronize inverse side
        if ($nic->getUser() !== $this) {
            $nic->setUser($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Posts>
     */
    public function getPosts(): Collection
    {
        return $this->posts;
    }

    public function addPost(Posts $post): static
    {
        if (!$this->posts->contains($post)) {
            $this->posts->add($post);
            $post->setUser($this);
        }

        return $this;
    }

    public function removePost(Posts $post): static
    {

        throw new \Exception('Cannot remove post from user. Posts must always have a user.');

        return $this;
    }


    public function getCars(): Collection
    {
        return $this->cars;
    }

    public function addCar(Cars $car): static
    {
        if (!$this->cars->contains($car)) {
            $this->cars->add($car);
            $car->addUser($this);
        }

        return $this;
    }

    public function removeCar(Cars $car): static
    {
        if ($this->cars->removeElement($car)) {
            $car->removeUser($this);
        }

        return $this;
    }
}
