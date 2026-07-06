<?php

namespace App\Repository\User;

use App\Entity\User\User;
use Doctrine\ORM\EntityRepository;

final class UserRepository extends EntityRepository
{
    public function findByEmail(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

}
