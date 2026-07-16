<?php

namespace Controller;

use App\Service\Auth\AuthService;
use DI\Attribute\Inject;
use Predis\Client as Redis;
use Traits\JsonTraits;

class Controller
{
    use JsonTraits;

    #[Inject]
    public AuthService $authService;

    #[Inject]
    public Redis $redis;

}