<?php

namespace App\Service\Auth;

use App\Repository\User\UserRepository;
use DI\Attribute\Inject;
use Firebase\JWT\JWT;

class AuthService
{
    #[Inject]
    public UserRepository $userRepository;

    public function login(string $email, string $password): string
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !password_verify($password, $user->getPassword())) {
            throw new \Exception('Credenciais inválidas', 401);
        }

        $now = time();
        $payload = [
            'sub'   => $user->getId(),
            'email' => $user->getEmail(),
            'iat'   => $now,
            'exp'   => $now + (365 * 24 * 3600),
        ];

        return JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');
    }
}
