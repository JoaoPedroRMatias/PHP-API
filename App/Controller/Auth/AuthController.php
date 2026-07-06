<?php

namespace Controller\Auth;

use App\Service\Auth\AuthService;
use App\Service\Push\PushService;
use DI\Attribute\Inject;
use Exception;
use Traits\JsonTraits;

class AuthController
{
    use JsonTraits;

    #[Inject]
    public AuthService $authService;

    #[Inject]
    public PushService $pushService;

    public function login($request, $response): mixed
    {
        try {
            $params = $request->getParsedBody();
            $token = $this->authService->login($params['email'], $params['password']);
            return $this->success($response, ['token' => $token]);

        } catch (Exception $e) {
            return $this->error(
                $response,
                ['title' => 'Unauthorized', 'description' => $e->getMessage(), 'code' => 'AUTH#001'],
                $e->getCode() ?: 400
            );
        }
    }

    public function savePushToken($request, $response): mixed
    {
        try {
            $user   = $request->getAttribute('user');
            $params = $request->getParsedBody();
            $token  = $params['token'] ?? null;

            if (!$token) {
                return $this->error($response, ['title' => 'Bad Request', 'description' => 'Token ausente', 'code' => 'AUTH#002'], 400);
            }

            $this->pushService->saveToken($user->sub, $token);
            return $this->success($response, ['saved' => true]);

        } catch (Exception $e) {
            return $this->error($response, ['title' => 'OOPS', 'description' => $e->getMessage(), 'code' => 'AUTH#003']);
        }
    }
}
