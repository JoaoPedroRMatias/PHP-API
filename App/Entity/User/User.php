<?php

namespace App\Entity\User;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\EntityBase;

#[ORM\Table(name: 'users')]
#[ORM\Entity(repositoryClass: \App\Repository\User\UserRepository::class)]
class User extends EntityBase
{
    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $email;

    #[ORM\Column(type: 'string', length: 255)]
    private string $password;

    public function __construct()
    {
        parent::__construct();
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'email'      => $this->email,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
    public function getId(): string { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): void { $this->password = $password; }

}
