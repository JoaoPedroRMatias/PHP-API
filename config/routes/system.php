<?php

use Slim\Routing\RouteCollectorProxy;

/** @var $app */
$app->group('/api', function (RouteCollectorProxy $group)
{
    $group->get('', [\Controller\Index\IndexController::class, 'get']);

    $group->group('/auth', function (RouteCollectorProxy $group)
    {
        $group->get('', [\Controller\Index\IndexController::class, 'getAuth']);
        $group->get('/status', [\Controller\Redis\RedisController::class, 'getStatus']);

    })->add(\App\Middleware\AuthMiddleware::class);
});
