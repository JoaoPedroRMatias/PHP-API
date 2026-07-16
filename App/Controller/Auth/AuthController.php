<?php

namespace Controller\Auth;

use Controller\Controller;
use Exception;
use Traits\JsonTraits;

class AuthController extends Controller
{
    use JsonTraits;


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
}
